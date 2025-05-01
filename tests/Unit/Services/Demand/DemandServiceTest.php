<?php

namespace Tests\Unit\Services\Demand;

use App\Jobs\DeleteTempDemands;
use App\Models\Category;
use App\Models\TempDemand;
use Exception;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Tests\TestCase;
use App\Jobs\CreateLeadFromDemand;
use App\Jobs\NotifyAdmins;
use App\Models\Company;
use App\Models\Demand;
use App\Models\Subcategory;
use App\Services\Demand\DemandService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;

class DemandServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_demand_successfully()
    {
        Bus::fake();
        Log::spy();

        $company     = Company::factory()->create(['name' => 'Test Co']);
        $subcategory = Subcategory::factory()->create(['name' => 'Steel']);

        $validated = [
            'company_id'     => $company->id,
            'subcategory_id' => $subcategory->id,
            'description'    => 'Need high-grade steel sheets',
        ];

        $service = new DemandService();
        $demand  = $service->createDemand($validated);

        $this->assertInstanceOf(Demand::class, $demand);
        $this->assertEquals($validated['description'], $demand->description);

        Bus::assertChained(
            [
                new CreateLeadFromDemand($demand),
                new NotifyAdmins(
                    subject: 'New demand added',
                    content: sprintf(
                                 '%s company just added a demand for %s with this description: %s',
                                 $company->name,
                                 $subcategory->name,
                                 $validated['description']
                             )
                ),
            ]
        );
    }

    public function test_create_demand_throws_and_logs_on_exception()
    {
        Log::shouldReceive('error')->once();
        Bus::fake();

        $this->expectException(Exception::class);

        $this->mock(Demand::class, function ($mock) {
            $mock->shouldReceive('create')->andThrow(new \Exception('DB failure'));
        });

        $service = new DemandService();
        $service->createDemand([]);
    }

    public function test_it_groups_demands_by_category_and_paginates()
    {
        $this->app['request']->merge(['page' => 1]);

        $company = Company::factory()->create();

        $categories = Category::factory()->count(2)->create();

        foreach ($categories as $category) {
            $subcategory = Subcategory::factory()->create(['category_id' => $category->id]);

            Demand::factory()->count(3)->create(
                [
                    'company_id'     => $company->id,
                    'subcategory_id' => $subcategory->id,
                ]
            );
        }

        $company->refresh();

        $service = new DemandService();
        $result  = $service->getDemandsGroupedByCategory($company);

        $this->assertInstanceOf(LengthAwarePaginator::class, $result);
        $this->assertEquals(2, $result->total());
        $this->assertEquals(1, $result->currentPage());
        $this->assertEquals(5, $result->perPage());

        foreach ($result->items() as $groupedDemands) {
            $this->assertTrue($groupedDemands->every(fn($d) => $d instanceof Demand));
        }
    }

    public function test_get_tmp_demands_grouped_by_category()
    {
        $this->app['request']->merge(['page' => 1]);

        $uuid = Str::uuid()->toString();
        Session::put(DemandService::TEMP_DEMAND_SESSION_KEY, $uuid);

        $category1 = Category::factory()->create();
        $category2 = Category::factory()->create();

        $subcategory1 = Subcategory::factory()->create(['category_id' => $category1->id]);
        $subcategory2 = Subcategory::factory()->create(['category_id' => $category2->id]);

        TempDemand::factory()->count(2)->create(
            [
                'uuid'           => $uuid,
                'subcategory_id' => $subcategory1->id,
                'category_id'    => $category1->id,
            ]
        );

        TempDemand::factory()->count(3)->create(
            [
                'uuid'           => $uuid,
                'subcategory_id' => $subcategory2->id,
                'category_id'    => $category2->id,
            ]
        );

        $service = new DemandService();
        $result  = $service->getTmpDemandsGroupedByCategory();

        $this->assertInstanceOf(LengthAwarePaginator::class, $result);
        $this->assertEquals(2, $result->total());
        $this->assertCount(2, $result->items());
    }

    public function test_create_demands_from_temp_creates_demands_and_clears_session()
    {
        $uuid = Str::uuid()->toString();
        Session::put(DemandService::TEMP_DEMAND_SESSION_KEY, $uuid);

        $company     = Company::factory()->create();
        $category    = Category::factory()->create();
        $subcategory = Subcategory::factory()->create(['category_id' => $category->id]);

        TempDemand::factory()->count(3)->create(
            [
                'uuid'           => $uuid,
                'subcategory_id' => $subcategory->id,
                'category_id'    => $category->id,
            ]
        );

        Bus::fake();

        $service = new DemandService();
        $service->createDemandsFromTemp($company->id);

        $this->assertDatabaseCount('demands', 3);
        $this->assertNull(Session::get(DemandService::TEMP_DEMAND_SESSION_KEY));
        Bus::assertDispatched(DeleteTempDemands::class);
    }

}
