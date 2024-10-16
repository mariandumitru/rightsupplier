<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Console\Command;

/**
 * one time command
 */
class UpdateCategoriesDescriptionsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-descriptions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("Update process started.");

        $categoriesData = [
            [
                "id"             => 1,
                "description"    => "Find premium building materials for hotel or restaurant projects. From concrete and wood to modern insulation and roofing, discover eco-friendly, durable materials perfect for any HoReCa business.",
                "description_ro" => "Găsește materiale de construcții premium pentru proiectele tale de hotel sau restaurant. De la beton și lemn la izolații moderne și materiale pentru acoperișuri, avem tot ce îți trebuie pentru afaceri HoReCa.",
            ],
            [
                "id"             => 2,
                "description"    => "Enhance your hotel, cafe, or restaurant with stylish furniture and decor. Choose from a vast range of contemporary, classic, and custom-made furniture to elevate guest experiences.",
                "description_ro" => "Îmbunătățește atmosfera hotelului, cafenelei sau restaurantului cu mobilier și decorațiuni de calitate. Alege dintr-o gamă largă de mobilier contemporan, clasic sau personalizat pentru a impresiona oaspeții.",
            ],
            [
                "id"             => 3,
                "description"    => "Discover a wide range of textiles for hotels, restaurants, and cafes. From luxury bedding to durable table linens, find premium fabrics that balance elegance and functionality.",
                "description_ro" => "Descoperă textile variate pentru hoteluri, restaurante și cafenele. De la lenjerii de pat luxoase la fețe de masă durabile, furnizorii noștri oferă țesături premium care combină eleganța cu funcționalitatea.",
            ],
            [
                "id"             => 4,
                "description"    => "Equip your professional kitchen with top-tier appliances. From industrial ovens to cooking tools, find high-quality kitchen equipment for restaurants, hotels, and catering businesses.",
                "description_ro" => "Dotează-ți bucătăria profesională cu echipamente de top. De la cuptoare industriale la ustensile de precizie, găsește echipamente de bucătărie de înaltă calitate pentru restaurante, hoteluri sau firme de catering.",
            ],
            [
                "id"             => 5,
                "description"    => "Complete your dining setup with elegant tableware. From fine china to durable cutlery and glassware, find stylish tableware that elevates your restaurant or hotel's dining experience.",
                "description_ro" => "Completează setup-ul mesei tale cu veselă elegantă. De la porțelanuri fine la tacâmuri și pahare durabile, găsește vesela perfectă pentru a îmbunătăți experiența culinară a oaspeților tăi.",
            ],
            [
                "id"             => 7,
                "description"    => "Modernize your hospitality business with advanced electronic systems. From hotel security to POS systems, discover electronics that enhance efficiency and customer satisfaction.",
                "description_ro" => "Modernizează afacerea ta din ospitalitate cu sisteme electronice avansate. De la sisteme de securitate hotelieră la soluții POS pentru restaurante, oferim tehnologii care îmbunătățesc eficiența și satisfacția clienților.",
            ],
            [
                "id"             => 8,
                "description"    => "Stock up on fresh bread and pastries. From artisanal breads to croissants, find high-quality baked goods for bakeries, hotels, or restaurant breakfast services.",
                "description_ro" => "Asigură-ți stocul de pâine și produse de patiserie proaspete. De la pâine artizanală la croissante, furnizorii noștri oferă produse de înaltă calitate pentru brutării, hoteluri sau restaurante.",
            ],
            [
                "id"             => 9,
                "description"    => "Source premium beverages for your restaurant, hotel, or cafe. Find fine wines, craft beers, spirits, and non-alcoholic drinks to complement your menu.",
                "description_ro" => "Sursă de băuturi premium pentru restaurantul, hotelul sau cafeneaua ta. Găsește vinuri fine, beri artizanale, băuturi spirtoase și non-alcoolice pentru a completa meniul tău.",
            ],
            [
                "id"             => 10,
                "description"    => "Equip your hotel with state-of-the-art facilities to ensure guest comfort. From room amenities to fitness equipment, find everything you need for modern hotel operations.",
                "description_ro" => "Echipează-ți hotelul cu dotări de ultimă generație pentru a asigura confortul oaspeților. Găsește tot ce ai nevoie, de la dotări pentru camere la echipamente de fitness, pentru un hotel modern.",
            ],
            [
                "id"             => 11,
                "description"    => "Connect with suppliers offering essential services for hotels and restaurants. From cleaning to marketing, our partners offer services that help you focus on your guests.",
                "description_ro" => "Colaborează cu furnizori care oferă servicii esențiale pentru hoteluri și restaurante. De la curățenie la marketing, partenerii noștri te ajută să te concentrezi pe oaspeți.",
            ],
            [
                "id"             => 12,
                "description"    => "Maintain high hygiene standards with professional cleaning supplies. Find eco-friendly detergents and industrial-grade equipment to keep your restaurant, hotel, or cafe spotless.",
                "description_ro" => "Menține standarde înalte de igienă cu produse profesionale de curățenie. Găsește detergenți ecologici și echipamente de curățenie industrială pentru restaurante, hoteluri și cafenele.",
            ],
            [
                "id"             => 13,
                "description"    => "Optimize your business with cutting-edge software. From hotel management systems to restaurant booking tools, find software designed to enhance efficiency in the HoReCa sector.",
                "description_ro" => "Optimizează-ți afacerea cu soluții software de ultimă generație. Găsește soluții personalizate pentru HoReCa, de la sisteme de management hotelier la platforme de rezervări.",
            ],
            [
                "id"             => 14,
                "description"    => "Find top-quality coffee shop equipment. From espresso machines to grinders and brewing tools, our suppliers provide everything you need to run a successful cafe.",
                "description_ro" => "Oferim espressoare, râșnițe și ustensile de preparare, toate necesare pentru o cafenea de succes. Dotează-ți cafeneaua cu echipamente de top pentru o experiență excepțională.",
            ],
            [
                "id"             => 23,
                "description"    => "Source fresh fruits and vegetables for your restaurant, hotel, or catering business. Our suppliers offer seasonal produce, ensuring your kitchen uses the freshest ingredients.",
                "description_ro" => "Sursă de fructe și legume proaspete pentru restaurantul, hotelul sau afacerea ta de catering. Găsește produse de sezon pentru a-ți asigura cele mai proaspete ingrediente.",
            ],
            [
                "id"             => 24,
                "description"    => "Find premium meat and fish suppliers for your restaurant or hotel. From fresh seafood to specialty cuts, source top-quality products for a superior culinary experience.",
                "description_ro" => "Găsește furnizori de carne și pește premium pentru restaurantul sau hotelul tău. De la fructe de mare proaspete la tăieturi speciale, oferim produse de calitate superioară pentru o experiență culinară de top.",
            ],
            [
                "id"             => 25,
                "description"    => "Get fresh dairy and eggs delivered to your hospitality business. From organic milk to artisanal cheeses, find high-quality products for your restaurant, hotel, or cafe.",
                "description_ro" => "Asigură-ți aprovizionarea cu lactate și ouă proaspete de la furnizori de încredere. Găsește produse de calitate, de la lapte organic la brânzeturi artizanale și ouă proaspete.",
            ],
            [
                "id"             => 26,
                "description"    => "Stock up on essential grocery items for your restaurant or hotel. From dry goods to bulk ingredients, find everything you need to keep your kitchen well-supplied.",
                "description_ro" => "Asigură-ți toate produsele necesare pentru bucătăria ta. Găsește produse alimentare uscate și ingrediente speciale pentru a menține aprovizionarea fără probleme.",
            ],
        ];

        $subcategoriesData = [
            [
                "id"             => 386,
                "description"    => "Explore high-quality tables and chairs designed for restaurants, hotels, and cafes. Our collection includes durable dining tables, bar stools, and comfortable chairs, built to withstand heavy use while maintaining style.",
                "description_ro" => "Descoperă mese și scaune de înaltă calitate pentru restaurante, hoteluri și cafenele. Colecția noastră include mese durabile, scaune de bar și scaune confortabile, proiectate pentru a rezista utilizării intense.",
            ],
            [
                "id"             => 387,
                "description"    => "Upgrade your guest rooms and lounges with premium sofas and beds. Our selection of sofas, armchairs, and beds offers a blend of luxury and durability to create a welcoming environment.",
                "description_ro" => "Modernizează camerele și zonele de lounge cu canapele și paturi premium. Selecția noastră de canapele, fotolii și paturi combină luxul și durabilitatea pentru un mediu primitor.",
            ],
            [
                "id"             => 388,
                "description"    => "Enhance your bar area with stylish and functional furniture, including bar counters, stools, and high tables. Our bar furniture combines modern design with practicality for cafes, restaurants, and hotels.",
                "description_ro" => "Îmbunătățește zona de bar cu mobilier stilat și funcțional, incluzând tejghele, scaune și mese înalte. Mobilierul nostru combină designul modern cu practicitatea.",
            ],
            [
                "id"             => 389,
                "description"    => "Furnish hotel rooms with high-quality room furniture that balances comfort and style. Our range includes beds, nightstands, and wardrobes designed for hospitality businesses.",
                "description_ro" => "Mobilează camerele de hotel cu mobilier de cameră de înaltă calitate, care echilibrează confortul și stilul. Gama noastră include paturi, noptiere și dulapuri, concepute pentru afaceri din ospitalitate.",
            ],
            [
                "id"             => 390,
                "description"    => "Add stylish interior decorations to elevate the appeal of your restaurant, cafe, or hotel. Our collection includes wall art, mirrors, and decorative lighting to create an inviting atmosphere.",
                "description_ro" => "Adaugă decorațiuni interioare stilate pentru a îmbunătăți estetica restaurantului, cafenelei sau hotelului tău. Colecția noastră include tablouri, oglinzi și corpuri de iluminat decorative.",
            ],
            [
                "id"             => 391,
                "description"    => "Brighten up your hospitality space with elegant lighting solutions. Our range includes chandeliers, pendant lights, and wall sconces, perfect for creating the ideal ambiance.",
                "description_ro" => "Iluminează spațiul de ospitalitate cu soluții de iluminat elegante. Gama noastră include candelabre, lămpi suspendate și aplice, perfecte pentru a crea ambianța ideală.",
            ],
            [
                "id"             => 392,
                "description"    => "Enhance outdoor spaces with durable and stylish furniture. Our collection includes patio tables, chairs, and umbrellas, designed to withstand weather conditions while offering comfort.",
                "description_ro" => "Îmbunătățește spațiile exterioare cu mobilier durabil și stilat. Gama noastră include mese și scaune de patio și umbrele, concepute pentru a rezista condițiilor meteo.",
            ],
            [
                "id"             => 393,
                "description"    => "Optimize your space with modular furniture solutions. Our modular sofas and storage units adapt to different layouts, making them perfect for restaurants, hotels, and cafes.",
                "description_ro" => "Optimizează-ți spațiul cu soluții de mobilier modular. Canapelele și unitățile de depozitare modulare se adaptează diverselor configurații, fiind ideale pentru restaurante, hoteluri și cafenele.",
            ],
            [
                "id"             => 394,
                "description"    => "Create a welcoming reception area with high-quality furniture, including desks and waiting area seating. Our reception furniture combines style, comfort, and durability.",
                "description_ro" => "Creează un spațiu de recepție primitor cu mobilier de calitate, incluzând birouri și scaune pentru zona de așteptare. Mobilierul nostru combină stilul, confortul și durabilitatea.",
            ],
            [
                "id"             => 395,
                "description"    => "Upgrade your buffet setup with stylish furniture, including buffet counters and serving stations. Our furniture ensures a seamless and elegant food service experience.",
                "description_ro" => "Îmbunătățește-ți setup-ul de bufet cu mobilier stilat, incluzând tejghele și stații de servire. Mobilierul nostru asigură o experiență de servire a alimentelor elegantă și eficientă.",
            ],
            [
                "id"             => 396,
                "description"    => "Furnish your poolside area with comfortable and weather-resistant swimming pool furniture. Our collection includes sun loungers and umbrellas for a luxurious atmosphere.",
                "description_ro" => "Mobilează zona de piscină cu mobilier confortabil și rezistent la intemperii. Colecția noastră include șezlonguri și umbrele pentru o atmosferă luxoasă.",
            ],
            [
                "id"             => 406,
                "description"    => "Find a diverse selection of glasses, mugs, and cups, perfect for any restaurant, cafe, or hotel. Our collection includes everything from elegant wine glasses to coffee mugs.",
                "description_ro" => "Descoperă o selecție variată de pahare, căni și cești, ideale pentru orice restaurant, cafenea sau hotel. Colecția noastră include de la pahare elegante la căni pentru cafea.",
            ],
            [
                "id"             => 407,
                "description"    => "Elevate your dining setup with premium porcelain, opal, and glass tableware. Our tableware is perfect for restaurants and hotels looking to combine elegance with practicality.",
                "description_ro" => "Îmbunătățește setup-ul mesei cu veselă premium din porțelan, opal și sticlă. Vesela noastră este ideală pentru restaurante și hoteluri ce îmbină eleganța cu practicitatea.",
            ],
            [
                "id"             => 408,
                "description"    => "Equip your restaurant with high-quality cutlery, including forks, knives, and spoons. Our cutlery ensures longevity and provides a premium dining experience for guests.",
                "description_ro" => "Dotează-ți restaurantul cu tacâmuri de înaltă calitate, inclusiv furculițe, cuțite și linguri. Tacâmurile noastre asigură durabilitate și o experiență premium pentru oaspeți.",
            ],
            [
                "id"             => 409,
                "description"    => "Complete your dining setup with essential table service accessories, including napkin holders and condiment dispensers. These accessories enhance efficiency and presentation.",
                "description_ro" => "Completează setup-ul mesei cu accesorii esențiale pentru servire, precum suporturi pentru șervețele și dozatoare de condimente. Aceste accesorii îmbunătățesc eficiența și prezentarea.",
            ],
            [
                "id"             => 410,
                "description"    => "Equip your bar with professional accessories, including cocktail shakers and bottle openers. These tools ensure smooth and fast drink preparation for cafes, restaurants, and hotels.",
                "description_ro" => "Dotează-ți barul cu accesorii profesionale, inclusiv shakere pentru cocktailuri și deschizătoare de sticle. Aceste instrumente asigură o preparare rapidă și eficientă a băuturilor.",
            ],
            [
                "id"             => 411,
                "description"    => "Stock up on high-quality disposable articles for your restaurant or cafe. Our selection includes plates, cups, and packaging made from sustainable materials, perfect for takeaway services.",
                "description_ro" => "Asigură-ți stocul de articole de unică folosință pentru restaurantul sau cafeneaua ta. Selecția noastră include farfurii, pahare și ambalaje din materiale sustenabile, ideale pentru servicii takeaway.",
            ],
            [
                "id"             => 412,
                "description"    => "Equip your professional kitchen with durable stainless steel furniture. From work tables to sinks, stainless steel furniture ensures long-lasting quality and easy cleaning.",
                "description_ro" => "Dotează-ți bucătăria profesională cu mobilier din oțel inoxidabil durabil. De la mese de lucru la chiuvete, mobilierul din oțel inoxidabil asigură calitate pe termen lung și ușurință în curățare.",
            ],
            [
                "id"             => 413,
                "description"    => "Create a seamless dining experience with high-quality self-service and buffet equipment, including heated buffet tables and food display units.",
                "description_ro" => "Creează o experiență de dining eficientă cu echipamente de autoservire și bufet, incluzând mese de bufet încălzite și vitrine pentru alimente.",
            ],
            [
                "id"             => 414,
                "description"    => "Outfit your bar with top-of-the-line bar equipment, including cocktail stations and bar refrigerators. Our equipment ensures fast service and high-quality beverage preparation.",
                "description_ro" => "Dotează-ți barul cu echipamente de top, incluzând stații de cocktailuri și frigidere pentru bar. Echipamentele noastre asigură o servire rapidă și prepararea băuturilor de calitate.",
            ],
            [
                "id"             => 415,
                "description"    => "Equip your restaurant's kitchen with premium cooking appliances, including grills, fryers, and ovens. Our equipment ensures efficient cooking for restaurants and hotels.",
                "description_ro" => "Dotează bucătăria restaurantului tău cu aparate de gătit premium, incluzând grătare, friteuze și cuptoare. Echipamentele noastre asigură gătitul eficient pentru restaurante și hoteluri.",
            ],
            [
                "id"             => 416,
                "description"    => "Find top-quality meat processing equipment, including grinders and slicers. Our equipment ensures precise cutting and grinding for optimal results in restaurants and butcher shops.",
                "description_ro" => "Descoperă echipamente de prelucrare a cărnii de înaltă calitate, incluzând mașini de tocat și feliatoare. Echipamentele noastre asigură tăierea și tocatul precis pentru rezultate optime.",
            ],
            [
                "id"             => 417,
                "description"    => "Discover a range of professional ovens, including convection and pizza ovens. Our ovens offer precise temperature control and high efficiency for restaurants and bakeries.",
                "description_ro" => "Descoperă o gamă de cuptoare profesionale, incluzând cuptoare cu convecție și pentru pizza. Cuptoarele noastre oferă control precis al temperaturii și eficiență ridicată.",
            ],
            [
                "id"             => 418,
                "description"    => "Equip your fast food restaurant with specialized equipment, including fryers and warming units. Our equipment ensures speed and consistency for high-volume operations.",
                "description_ro" => "Dotează-ți restaurantul fast food cu echipamente specializate, incluzând friteuze și unități de încălzire. Echipamentele noastre asigură rapiditate și consistență pentru operațiuni cu volum mare.",
            ],
            [
                "id"             => 419,
                "description"    => "Keep ingredients fresh with reliable refrigeration solutions, including upright refrigerators and cold storage rooms, tailored to meet the needs of restaurants and hotels.",
                "description_ro" => "Menține-ți ingredientele proaspete cu soluții de răcire de încredere, incluzând frigidere verticale și camere frigorifice, concepute pentru restaurante și hoteluri.",
            ],
            [
                "id"             => 420,
                "description"    => "Serve delicious ice cream with professional machines and display freezers. Our equipment helps cafes and restaurants deliver high-quality frozen desserts with ease.",
                "description_ro" => "Servește înghețată delicioasă cu ajutorul mașinilor și vitrinelor frigorifice profesionale. Echipamentele noastre ajută cafenelele și restaurantele să livreze deserturi de calitate.",
            ],
            [
                "id"             => 421,
                "description"    => "Create perfect pastries with specialized patisserie equipment, including dough sheeters and ovens. Our equipment meets the needs of bakeries and restaurants producing high-quality baked goods.",
                "description_ro" => "Realizează produse de patiserie perfecte cu echipamente specializate, incluzând întinzătoare de aluat și cuptoare. Echipamentele noastre satisfac nevoile brutăriilor și restaurantelor.",
            ],
            [
                "id"             => 422,
                "description"    => "Find the perfect equipment to make authentic pizza and pretzels. We offer professional pizza ovens, dough mixers, and pretzel warmers for quality and consistency.",
                "description_ro" => "Găsește echipamentele perfecte pentru a prepara pizza și covrigi autentici. Oferim cuptoare profesionale pentru pizza, mixere de aluat și unități de încălzire pentru covrigi.",
            ],
            [
                "id"             => 423,
                "description"    => "Ensure spotless dishes with commercial dishwashers, including under-counter models and conveyor belt systems, perfect for maintaining hygiene in high-volume restaurants.",
                "description_ro" => "Asigură-ți vase și tacâmuri impecabile cu mașini de spălat vase comerciale, inclusiv modele sub blat și pe bandă, ideale pentru restaurantele cu volum mare.",
            ],
            [
                "id"             => 425,
                "description"    => "Outfit your bakery with top-of-the-line equipment, including dough mixers and ovens. Our equipment helps bakers produce high-quality baked goods efficiently.",
                "description_ro" => "Dotează-ți brutăria cu echipamente de top, incluzând mixere de aluat și cuptoare. Echipamentele noastre ajută brutarii să producă produse de panificație de calitate.",
            ],
            [
                "id"             => 426,
                "description"    => "Display your culinary creations in high-quality showcases, including refrigerated and ambient display cases, designed to present food attractively while maintaining freshness.",
                "description_ro" => "Prezintă-ți creațiile culinare în vitrine de calitate, incluzând vitrine frigorifice și ambientale, concepute pentru a menține prospețimea și prezentarea atractivă a alimentelor.",
            ],
            [
                "id"             => 427,
                "description"    => "Streamline food preparation with high-quality GN trays. Available in various sizes, these trays are essential for efficient food storage and serving in restaurants and hotels.",
                "description_ro" => "Optimizează prepararea alimentelor cu tăvi GN de înaltă calitate. Disponibile în diverse dimensiuni, aceste tăvi sunt esențiale pentru depozitarea și servirea eficientă a alimentelor.",
            ],
            [
                "id"             => 428,
                "description"    => "Equip your kitchen with high-performance hobs and hoods for optimal cooking and ventilation. Our range of hobs, paired with powerful extractor hoods, ensures efficient cooking.",
                "description_ro" => "Dotează-ți bucătăria cu plite și hote performante pentru condiții optime de gătit și ventilație. Plitele noastre, alături de hote puternice, asigură un gătit eficient.",
            ],
            [
                "id"             => 494,
                "description"    => "Discover a wide range of professional coffee equipment, from espresso machines to grinders and brewing systems, ensuring every cup is brewed to perfection.",
                "description_ro" => "Descoperă o gamă variată de echipamente profesionale pentru cafea, de la espressoare la râșnițe și sisteme de brewing, asigurând o preparare perfectă pentru fiecare ceașcă.",
            ],
            [
                "id"             => 495,
                "description"    => "Equip your baristas with the best tools for crafting coffee beverages. Our selection includes tampers, frothers, and precision scales to ensure speed and accuracy.",
                "description_ro" => "Dotează-ți barista-ii cu cele mai bune ustensile pentru prepararea cafelei. Selecția noastră include tamperi, spumătoare și cântare de precizie pentru viteză și acuratețe.",
            ],
            [
                "id"             => 496,
                "description"    => "Make delicious waffles with a professional-grade waffle maker, ensuring even cooking and crispy results, perfect for cafes, hotels, and breakfast restaurants.",
                "description_ro" => "Prepară waffles delicioase cu un aparat profesional, care asigură o gătire uniformă și crocantă, ideal pentru cafenele, hoteluri și restaurante de mic dejun.",
            ],
            [
                "id"             => 497,
                "description"    => "Create perfect milkshakes with a high-performance machine. Our milkshake makers provide fast, efficient blending for smooth, delicious results every time.",
                "description_ro" => "Prepară milkshake-uri perfecte cu o mașină de înaltă performanță. Mașinile noastre asigură o amestecare rapidă și eficientă pentru rezultate cremoase și delicioase.",
            ],
            [
                "id"             => 499,
                "description"    => "Expand your coffee shop’s offerings with specialized equipment for teas, smoothies, and other drinks. Our equipment ensures consistency and ease for a wide variety of beverages.",
                "description_ro" => "Diversifică oferta cafenelei tale cu echipamente pentru ceaiuri, smoothie-uri și alte băuturi. Echipamentele noastre asigură consistență și eficiență în prepararea băuturilor.",
            ],
            [
                "id"             => 528,
                "description"    => "Connect with top suppliers specializing in hospitality event planning services. Find experts in venue management, event logistics, and catering coordination tailored to the hospitality industry.",
                "description_ro" => "Conectează-te cu furnizori specializați în servicii de planificare a evenimentelor în ospitalitate. Găsește experți în gestionarea locațiilor, logistică și coordonare de catering.",
            ],
        ];

        foreach ($categoriesData as $datum) {
            $category = Category::findOrFail($datum["id"]);

            if (is_null($category)) {
                $this->info("Category " . $datum["id"] . " not found.");
                continue;
            }

            $category->description    = $datum["description"];
            $category->description_ro = $datum["description_ro"];
            $category->save();
        }

        foreach ($subcategoriesData as $datum) {
            $subcategory = Subcategory::findOrFail($datum["id"]);

            if (is_null($subcategory)) {
                $this->info("Category " . $datum["id"] . " not found.");
                continue;
            }

            $subcategory->description    = $datum["description"];
            $subcategory->description_ro = $datum["description_ro"];
            $subcategory->save();
        }
    }
}
