<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Section;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FirstBlogPostsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $post = Post::create(
            [
                'slug'             => Str::slug('Cum să alegi furnizori HoReCa în România: Ghid complet pentru restaurante, hoteluri și cafenele'),
                'title'            => 'Cum să alegi furnizori HoReCa în România: Ghid complet pentru restaurante, hoteluri și cafenele',
                'summary'          => "Acest ghid îți oferă sfaturi practice despre cum să alegi cei mai buni furnizori HoReCa pentru restaurante, hoteluri și cafenele din România, abordând criterii esențiale, tendințe actuale și soluții pentru optimizarea costurilor.",
                'first_paragraph'  => "Industria HoReCa din România evoluează rapid, iar alegerea furnizorilor potriviți este esențială pentru succesul oricărei afaceri din domeniu. Fie că gestionezi un restaurant, hotel, cafenea sau bar, colaborarea cu furnizori profesioniști și de încredere poate face diferența între profitabilitate și pierderi semnificative.",
                'second_paragraph' => "Astăzi, piața oferă o varietate impresionantă de furnizori de echipamente, utilaje, mobilier, ingrediente alimentare, soluții software și consumabile profesionale. Este crucial să alegi furnizori care să răspundă nevoilor specifice ale afacerii tale, oferindu-ți produse de calitate la prețuri competitive.",
                'third_paragraph'  => "În plus, provocările recente precum inflația și noile cerințe legislative (de exemplu: cerinte ANPC meniu restaurant sau legea bacsisului horeca) impun o abordare strategică și atentă în selecția furnizorilor. Un furnizor bun poate contribui semnificativ la optimizare costuri restaurant și reducerea risipei alimentare.",
                'conclusion'       => "Alegerea corectă a furnizorilor HoReCa este esențială pentru eficiența operațională și profitabilitatea afacerii tale. Ține cont de criteriile de selecție prezentate, fii atent la tendințele pieței și utilizează instrumente moderne precum RightSupplier pentru a te conecta rapid și sigur cu furnizorii potriviți afacerii tale.",
                'image_url'        => "https://rightsupplier-prod.s3.eu-central-1.amazonaws.com/blog/how_to_choose_the_rs_9-jul.png",
            ]
        );

        $sections = $this->sectionsForFirstPost($post);

        foreach ($sections as $section) {
            Section::create($section);
        }
    }

    private function sectionsForFirstPost(Post $post): array
    {
        return [
            [
                'post_id' => $post->id,
                'title'   => "Criterii esențiale în alegerea furnizorilor HoReCa",
                'content' => "Pentru a selecta cei mai buni furnizori, trebuie să iei în considerare câteva criterii clare:
Calitatea produselor: Indiferent că este vorba despre echipamente bucătărie eficiente energetic, mobilier horeca personalizat sau produse alimentare ieftine și premium, calitatea trebuie să fie prioritară
Oferta și prețurile competitive: Analizează și compară preturi, promotii, oferte speciale și facilități precum transport gratuit sau finantare utilaje
Reputația și testimonialele clienților: Verifică recenzii online, inclusiv cele referitoare la branduri populare precum Maxigel, Horeca Express sau FreyaPOS
",
            ],
            [
                'post_id' => $post->id,
                'title'   => "Tendințe HoReCa 2025: Cum influențează alegerea furnizorilor",
                'content' => "Pentru anul 2025, se prefigurează tendințe clare în HoReCa din România, cum ar fi sustenabilitatea, digitalizarea și automatizarea proceselor. Furnizorii ideali vor fi cei care oferă:

Solutii horeca la inflatie și strategii adaptare la inflatie horeca;

Ambalaje biodegradabile, pahare carton personalizate en-gros și produse ecologice;

Soluții digitale, cum ar fi software gestiune restaurant sau sistem POS horeca, esențiale pentru optimizarea operațională.",
            ],
            [
                'post_id' => $post->id,
                'title'   => "Cum să găsești furnizori de încredere rapid și eficient",
                'content' => "Pentru a simplifica procesul de selecție a furnizorilor și a economisi timp, utilizează platforme dedicate precum RightSupplier. Această platformă B2B facilitează conectarea rapidă cu furnizori verificați și specializați din România și Europa. Cu RightSupplier, restaurantele, hotelurile și cafenelele pot compara rapid oferte, accesa cataloage cu echipamente, ingrediente, textile hoteliere și beneficia de contacte directe ale furnizorilor relevanți. Află mai multe și conectează-te cu furnizori de încredere aici: https://rightsupplier.eu",
            ],

        ];
    }
}
