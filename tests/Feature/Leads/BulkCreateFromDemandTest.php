<?php

namespace Feature\Leads;

use App\Models\Category;
use App\Models\Company;
use App\Models\Demand;
use App\Models\Offering;
use App\Models\Subcategory;
use App\Models\User;
use App\Services\Lead\LeadsService;
use Illuminate\Support\Facades\App;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BulkCreateFromDemandTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_leads_for_matching_suppliers()
    {
        $category    = Category::factory()->create();
        $subcategory = Subcategory::factory()->create(['category_id' => $category->id]);

        $buyer = Company::factory()->create();
        User::factory()->create(['company_id' => $buyer->id]);

        $supplier1 = Company::factory()->create();
        User::factory()->create(['company_id' => $supplier1->id]);

        $supplier2 = Company::factory()->create();
        User::factory()->create(['company_id' => $supplier2->id]);

        $supplier3 = Company::factory()->create();
        User::factory()->create(['company_id' => $supplier3->id]);

        Offering::factory()->create(['company_id' => $supplier1->id, 'subcategory_id' => $subcategory->id]);
        Offering::factory()->create(['company_id' => $supplier2->id, 'subcategory_id' => $subcategory->id]);
        Offering::factory()->create(['company_id' => $supplier3->id, 'subcategory_id' => $subcategory->id]);

        $demand = Demand::factory()->create(
            [
                'company_id'     => $buyer->id,
                'subcategory_id' => $subcategory->id,
            ]
        );

        $service = App::make(LeadsService::class);
        $service->bulkCreateFromDemand($demand);

        $this->assertDatabaseCount('leads', 3);
    }
}
