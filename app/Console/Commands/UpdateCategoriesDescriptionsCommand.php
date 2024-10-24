<?php

namespace App\Console\Commands;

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

        $subcategoriesData = [
            [
                "id"             => 397,
                "description"    => "Provide your guests with the ultimate comfort using high-quality bed linen and pillows. From soft sheets to supportive pillows, these textiles are essential for a restful stay. RightSupplier connects you with suppliers offering a range of durable and luxurious bed linens and pillows tailored to meet the needs of your hotel.",
                "description_ro" => "Oferă oaspeților tăi confortul suprem cu lenjerii de pat și perne de înaltă calitate. De la cearșafuri moi la perne care oferă susținere, aceste textile sunt esențiale pentru un somn odihnitor. RightSupplier te conectează cu furnizori care oferă o gamă variată de lenjerii durabile și luxoase, adaptate nevoilor hotelului tău.",
            ],
            [
                "id"             => 398,
                "description"    => "Enhance the look and functionality of your hotel rooms with stylish and durable curtains and drapes. Designed to control light, improve privacy, and add a touch of elegance, these textiles are a key component of room design. RightSupplier helps you find trusted suppliers offering a variety of curtains and drapes to complement your hotel’s interior.",
                "description_ro" => "Îmbunătățește aspectul și funcționalitatea camerelor de hotel cu perdele și draperii elegante și durabile. Aceste textile controlează lumina, oferă intimitate și adaugă un plus de rafinament în designul camerei. RightSupplier te ajută să găsești furnizori de încredere care oferă o varietate de perdele și draperii potrivite pentru interiorul hotelului tău",
            ],
            [
                "id"             => 399,
                "description"    => "Offer your guests soft and absorbent towels and bath linens for a luxurious experience. From bath towels to hand towels and washcloths, these items are essential for guest comfort. RightSupplier links you with suppliers offering high-quality, durable bath linens designed to withstand frequent use in hospitality settings.",
                "description_ro" => "Transformă experiența de luat masa în hotelul sau spațiul tău de evenimente cu huse de masă și scaun de înaltă calitate. Aceste textile protejează mobilierul și îmbunătățesc atmosfera din sălile de mese. RightSupplier te conectează cu furnizori care oferă huse durabile și elegante, disponibile într-o gamă largă de culori și materiale.",
            ],
            [
                "id"             => 400,
                "description"    => "Offer your guests soft and absorbent towels and bath linens for a luxurious experience. From bath towels to hand towels and washcloths, these items are essential for guest comfort. RightSupplier links you with suppliers offering high-quality, durable bath linens designed to withstand frequent use in hospitality settings.",
                "description_ro" => "Oferă oaspeților tăi prosoape și lenjerii de baie moi și absorbante pentru o experiență de lux. De la prosoape de baie la prosoape de mâini și fețe, aceste articole sunt esențiale pentru confortul oaspeților. RightSupplier te ajută să găsești furnizori de prosoape și lenjerii de baie de înaltă calitate, durabile și potrivite pentru utilizarea frecventă în hoteluri.",
            ],
            [
                "id"             => 401,
                "description"    => "Equip your staff with professional and comfortable uniforms that reflect your hotel’s image. From housekeeping to front desk attire, these textiles are crucial for creating a cohesive brand appearance. RightSupplier helps you find suppliers offering durable, stylish staff uniforms designed for daily use in hospitality environments.",
                "description_ro" => "Echipează-ți personalul cu uniforme profesionale și confortabile care reflectă imaginea hotelului tău. De la ținutele pentru menaj la cele de recepție, aceste textile sunt esențiale pentru crearea unei imagini coerente a brandului. RightSupplier te conectează cu furnizori care oferă uniforme durabile și elegante, concepute pentru utilizarea zilnică în mediul hotelier.",
            ],
            [
                "id"             => 402,
                "description"    => "Complete your hotel’s textile needs with essential accessories, including decorative cushions, bed runners, and more. These small touches add both comfort and style to guest rooms. RightSupplier connects you with suppliers offering a variety of textile accessories to enhance the overall aesthetic of your hotel.",
                "description_ro" => "Completează necesarul textil al hotelului cu accesorii esențiale, precum perne decorative, traverse de pat și alte articole care adaugă stil și confort camerelor. RightSupplier te ajută să găsești furnizori care oferă o varietate de accesorii textile, menite să îmbunătățească aspectul general al hotelului tău.",
            ],
            [
                "id"             => 403,
                "description"    => "Enhance the warmth and style of your hotel with high-quality carpets and rugs. These textiles not only add comfort but also reduce noise and improve room aesthetics. RightSupplier links you with suppliers offering durable and stylish carpets and rugs designed to meet the demands of busy hotel environments.",
                "description_ro" => "Îmbunătățește atmosfera și confortul hotelului tău cu covoare și mochete de înaltă calitate. Aceste textile nu doar că oferă confort, dar reduc și zgomotul, aducând totodată un plus estetic camerelor. RightSupplier te conectează cu furnizori care oferă covoare și mochete durabile și elegante, adaptate cerințelor hotelurilor cu trafic intens.",
            ],
            [
                "id"             => 404,
                "description"    => "Pamper your guests with luxurious bathrobes and slippers that provide comfort and relaxation during their stay. These textiles are an essential part of the in-room experience, especially in spa or luxury hotels. RightSupplier helps you find suppliers offering high-quality bathrobes and slippers that combine comfort with durability.",
                "description_ro" => "Răsfață-ți oaspeții cu halate și papuci de lux, care oferă confort și relaxare pe durata șederii lor. Aceste textile sunt esențiale pentru a crea o experiență deosebită, în special în hotelurile cu spa sau de lux. RightSupplier te ajută să găsești furnizori care oferă halate și papuci de înaltă calitate, combinând confortul cu durabilitatea.",
            ],
            [
                "id"             => 405,
                "description"    => "Protect your mattresses and pillows with durable, easy-to-clean bed and pillow covers. These protective textiles are essential for maintaining hygiene and extending the life of your bedding. RightSupplier connects you with suppliers offering a range of bed and pillow covers designed for frequent use in hospitality settings.",
                "description_ro" => "Protejează saltelele și pernele cu huse durabile și ușor de curățat. Aceste textile sunt esențiale pentru menținerea igienei și prelungirea duratei de viață a lenjeriilor de pat. RightSupplier te conectează cu furnizori care oferă o gamă largă de huse pentru paturi și perne, concepute pentru utilizare frecventă în hoteluri.",
            ],
            [
                "id"             => 4,
                "description"    => "Find high-quality pork meat tailored to the specific needs of your restaurant or hotel. Whether you're looking for fresh cuts or processed pork products, our suppliers offer a variety of options to ensure you get the best in flavor and consistency. RightSupplier connects you with trusted suppliers of premium pork meat for hospitality businesses.",
                "description_ro" => "Găsește carne de porc de înaltă calitate, adaptată nevoilor specifice ale restaurantului sau hotelului tău. Fie că ești în căutarea unor bucăți proaspete sau a produselor din carne de porc procesată, furnizorii noștri oferă o varietate de opțiuni pentru a asigura cel mai bun gust și consistență. RightSupplier te conectează cu furnizori de încredere care oferă carne de porc premium pentru afacerile din ospitalitate.",
            ],
            [
                "id"             => 5,
                "description"    => "Offer your guests premium beef, from tender steaks to ground beef for versatile cooking. Whether it's grass-fed or grain-fed, our suppliers provide top-grade beef cuts for any culinary need. RightSupplier helps you find reliable suppliers offering a wide range of high-quality beef products to elevate your menu.",
                "description_ro" => "Oferă oaspeților tăi carne de vită premium, de la fripturi fragede la carne de vită tocată, ideală pentru gătit diversificat. Fie că este vită crescută cu iarbă sau cu cereale, furnizorii noștri oferă tăieturi de carne de vită de înaltă calitate pentru orice nevoie culinară. RightSupplier te ajută să găsești furnizori de încredere care oferă o gamă variată de produse din carne de vită de calitate superioară, pentru a-ți îmbunătăți meniul.",
            ],
            [
                "id"             => 6,
                "description"    => "Source fresh and high-quality chicken meat, essential for any restaurant or hotel kitchen. From whole chickens to specific cuts like breasts or thighs, our suppliers ensure you get tender, flavorful chicken suited for your needs. RightSupplier connects you with top suppliers offering a variety of chicken meat options.",
                "description_ro" => "Achiziționează carne de pui proaspătă și de calitate, esențială pentru orice bucătărie de restaurant sau hotel. De la pui întregi la bucăți specifice, cum ar fi pieptul sau pulpele, furnizorii noștri îți oferă carne de pui fragedă și plină de savoare, adaptată nevoilor tale. RightSupplier te conectează cu furnizori de top care oferă o varietate de opțiuni de carne de pui.",
            ],
            [
                "id"             => 7,
                "description"    => "Enhance your menu with gourmet meat specialties, including cured meats, sausages, and pâtés. These premium products add unique flavors and variety to your offerings. RightSupplier helps you find suppliers that specialize in high-quality, artisanal meat products that will impress your guests.",
                "description_ro" => "Îmbunătățește-ți meniul cu specialități gourmet din carne, inclusiv mezeluri, cârnați și pateuri. Aceste produse premium adaugă arome unice și diversitate în ofertă. RightSupplier te ajută să găsești furnizori specializați în produse din carne de înaltă calitate, artizanale, care îți vor impresiona oaspeții.",
            ],
            [
                "id"             => 8,
                "description"    => "Provide fresh, sustainable fish options to your guests, whether you're serving fillets, whole fish, or seafood-based dishes. RightSupplier connects you with suppliers offering a wide variety of fish products, ensuring freshness and quality that meet the standards of any fine dining establishment.",
                "description_ro" => "Oferă oaspeților tăi opțiuni de pește proaspăt și sustenabil, fie că servești fileuri, pește întreg sau preparate pe bază de pește. RightSupplier te conectează cu furnizori care oferă o gamă variată de produse din pește, asigurând prospețime și calitate care să îndeplinească standardele oricărui restaurant de lux.",
            ],
            [
                "id"             => 10,
                "description"    => "Source premium seafood for your restaurant or hotel, from shrimp and scallops to clams and lobster. Whether you're looking for fresh or frozen options, RightSupplier helps you find suppliers that offer high-quality seafood products, ensuring flavor and sustainability.",
                "description_ro" => "Achiziționează fructe de mare premium pentru restaurantul sau hotelul tău, de la creveți și scoici la midii și homari. Fie că ești în căutarea unor produse proaspete sau congelate, RightSupplier te ajută să găsești furnizori care oferă fructe de mare de înaltă calitate, asigurând savoare și sustenabilitate.",
            ],
            [
                "id"             => 528,
                "description"    => "Offer tender, flavorful lamb meat to your guests, perfect for a variety of dishes. From lamb chops to ground lamb, our suppliers provide fresh, high-quality cuts that meet the needs of any hotel or restaurant kitchen. RightSupplier connects you with trusted suppliers specializing in premium lamb meat.",
                "description_ro" => "Oferă oaspeților tăi carne de miel fragedă și plină de savoare, perfectă pentru o varietate de preparate. De la cotlete de miel la carne de miel tocată, furnizorii noștri îți oferă tăieturi proaspete și de calitate superioară, care îndeplinesc nevoile oricărei bucătării de hotel sau restaurant. RightSupplier te conectează cu furnizori de încredere specializați în carne de miel premium.",
            ],

            [
                "id"             => 1,
                "description"    => "Source fresh, high-quality fruits for your restaurant or hotel. From seasonal to exotic varieties, our suppliers ensure that you receive fruits at peak freshness, perfect for enhancing your menu. RightSupplier connects you with trusted suppliers offering a wide range of fruit products to suit all your culinary needs.",
                "description_ro" => "Achiziționează fructe proaspete și de înaltă calitate pentru restaurantul sau hotelul tău. De la fructe de sezon la varietăți exotice, furnizorii noștri se asigură că primești fructe la prospețime maximă, perfecte pentru a-ți îmbunătăți meniul. RightSupplier te conectează cu furnizori de încredere care oferă o gamă largă de produse din fructe pentru toate nevoile tale culinare.",
            ],
            [
                "id"             => 2,
                "description"    => "Find fresh, high-quality vegetables to complement your dishes. Whether you need seasonal greens, root vegetables, or specialty varieties, our suppliers provide the best produce to elevate your menu. RightSupplier connects you with reliable suppliers offering a wide selection of vegetables for your hospitality business.",
                "description_ro" => "Găsește legume proaspete și de înaltă calitate pentru a-ți completa preparatele. Fie că ai nevoie de verdețuri de sezon, legume rădăcinoase sau varietăți speciale, furnizorii noștri oferă cele mai bune produse pentru a-ți îmbunătăți meniul. RightSupplier te conectează cu furnizori de încredere care oferă o selecție variată de legume pentru afacerea ta din domeniul ospitalității.",
            ],
            [
                "id"             => 3,
                "description"    => "Access a wide range of frozen fruits and vegetables that retain their freshness and nutritional value. Whether for off-season use or storage convenience, frozen produce ensures quality and flavor in your kitchen. RightSupplier connects you with suppliers offering frozen products that meet the needs of your restaurant or hotel.",
                "description_ro" => "Accesează o gamă variată de fructe și legume congelate care își păstrează prospețimea și valoarea nutritivă. Fie că este pentru utilizarea în afara sezonului sau pentru conveniența depozitării, produsele congelate asigură calitate și savoare în bucătăria ta. RightSupplier te conectează cu furnizori care oferă produse congelate ce îndeplinesc nevoile restaurantului sau hotelului tău.",
            ],
            [
                "id"             => 9,
                "description"    => "Offer your guests premium organic fruits and vegetables that are free from synthetic pesticides and chemicals. Our suppliers provide certified organic produce to meet the growing demand for healthier, eco-friendly options. RightSupplier connects you with trusted suppliers specializing in organic products for your hotel or restaurant.",
                "description_ro" => "Oferă oaspeților tăi fructe și legume organice premium, fără pesticide sintetice și substanțe chimice. Furnizorii noștri oferă produse certificate organic, pentru a satisface cererea tot mai mare de opțiuni mai sănătoase și ecologice. RightSupplier te conectează cu furnizori de încredere, specializați în produse organice pentru hotelul sau restaurantul tău.",
            ],
            [
                "id"             => 520,
                "description"    => "Add fresh, aromatic herbs to your dishes to enhance flavors and aromas. Whether you're looking for basil, thyme, parsley, or more exotic herbs, our suppliers offer a wide variety of options to suit your culinary needs. RightSupplier helps you find reliable suppliers for high-quality aromatic herbs.",
                "description_ro" => "Adaugă ierburi aromatice proaspete în preparatele tale pentru a îmbunătăți aromele și mirosurile. Fie că ești în căutarea busuiocului, cimbrului, pătrunjelului sau altor ierburi exotice, furnizorii noștri oferă o varietate largă de opțiuni pentru nevoile tale culinare. RightSupplier te ajută să găsești furnizori de încredere pentru ierburi aromatice de înaltă calitate.",
            ],
            [
                "id"             => 521,
                "description"    => "Source a variety of nuts, perfect for enhancing dishes, creating snacks, or serving as healthy ingredients. Whether you need almonds, walnuts, cashews, or other varieties, our suppliers provide fresh, premium-quality nuts. RightSupplier connects you with reliable suppliers offering a wide selection of nuts for your hospitality business.",
                "description_ro" => "Achiziționează o varietate de nuci, perfecte pentru a îmbunătăți preparatele, pentru gustări sau ca ingrediente sănătoase. Fie că ai nevoie de migdale, nuci, caju sau alte varietăți, furnizorii noștri oferă nuci proaspete și de calitate premium. RightSupplier te conectează cu furnizori de încredere care oferă o selecție variată de nuci pentru afacerea ta din domeniul ospitalității.",
            ],
            [
                "id"             => 522,
                "description"    => "Offer a variety of pickles to complement your dishes and enhance the dining experience. From classic pickled cucumbers to more unique pickled vegetables, our suppliers provide high-quality products that add flavor and texture to any meal. RightSupplier connects you with trusted suppliers specializing in pickles for your restaurant or hotel.",
                "description_ro" => "Oferă o varietate de murături pentru a-ți completa preparatele și a îmbunătăți experiența culinară. De la castraveți murați clasici la legume murate mai speciale, furnizorii noștri oferă produse de înaltă calitate care adaugă savoare și textură oricărui preparat. RightSupplier te conectează cu furnizori de încredere specializați în murături pentru restaurantul sau hotelul tău.",
            ],
            [
                "id"             => 354,
                "description"    => "Offer your guests refreshing bottled water, available in still, sparkling, and flavored varieties. Our suppliers ensure that you get high-quality water products perfect for any hospitality setting. RightSupplier connects you with reliable suppliers offering bottled water options that suit your hotel or restaurant's needs.",
                "description_ro" => "Oferă oaspeților tăi apă îmbuteliată răcoritoare, disponibilă în variante plate, carbogazoase și aromatizate. Furnizorii noștri îți asigură produse de apă de înaltă calitate, perfecte pentru orice unitate de ospitalitate. RightSupplier te conectează cu furnizori de încredere care oferă opțiuni de apă îmbuteliată potrivite pentru nevoile hotelului sau restaurantului tău."
            ],
            [
                "id"             => 355,
                "description"    => "Provide a wide range of juices, from fresh-squeezed to packaged options, to cater to your guests' preferences. Whether you're looking for orange, apple, or exotic fruit juices, our suppliers offer high-quality products to elevate your beverage service. RightSupplier connects you with trusted suppliers specializing in premium juices.",
                "description_ro" => "Oferă o gamă variată de sucuri, de la cele proaspăt stoarse la cele ambalate, pentru a satisface preferințele oaspeților tăi. Fie că ești în căutarea sucului de portocale, mere sau fructe exotice, furnizorii noștri oferă produse de înaltă calitate pentru a îmbunătăți serviciul tău de băuturi. RightSupplier te conectează cu furnizori de încredere specializați în sucuri premium."
            ],
            [
                "id"             => 356,
                "description"    => "Source a variety of alcoholic drinks, from spirits and liqueurs to ready-made cocktails, to elevate your bar or restaurant offering. Our suppliers provide a wide range of alcoholic beverages to suit all tastes. RightSupplier connects you with reliable suppliers offering high-quality alcoholic drinks for your hospitality business.",
                "description_ro" => "Achiziționează o varietate de băuturi alcoolice, de la băuturi spirtoase și lichioruri la cocktailuri gata preparate, pentru a îmbunătăți oferta barului sau restaurantului tău. Furnizorii noștri oferă o gamă largă de băuturi alcoolice pentru a satisface toate gusturile. RightSupplier te conectează cu furnizori de încredere care oferă băuturi alcoolice de înaltă calitate pentru afacerea ta din domeniul ospitalității."
            ],
            [
                "id"             => 357,
                "description"    => "Enhance your wine selection with a range of red, white, and sparkling wines sourced from top vineyards. Our suppliers provide high-quality wines to meet the demands of any hotel or restaurant wine list. RightSupplier helps you find reliable suppliers offering premium wines to complement your dining experience.",
                "description_ro" => "Îmbunătățește selecția de vinuri cu o gamă de vinuri roșii, albe și spumante provenite de la podgorii de top. Furnizorii noștri oferă vinuri de înaltă calitate pentru a satisface cerințele oricărei liste de vinuri din hoteluri sau restaurante. RightSupplier te ajută să găsești furnizori de încredere care oferă vinuri premium pentru a completa experiența culinară."
            ],
            [
                "id"             => 358,
                "description"    => "Serve your guests a variety of beer options, from local craft brews to international favorites. Our suppliers offer a wide selection of beers, including lagers, ales, and stouts, perfect for any bar or restaurant. RightSupplier connects you with trusted suppliers to meet your beer supply needs.",
                "description_ro" => "Servește oaspeților tăi o varietate de opțiuni de bere, de la beri artizanale locale la favorite internaționale. Furnizorii noștri oferă o gamă largă de beri, inclusiv lager, ale și stout, perfecte pentru orice bar sau restaurant. RightSupplier te conectează cu furnizori de încredere pentru a satisface nevoile tale de aprovizionare cu bere."
            ],
            [
                "id"             => 359,
                "description"    => "Offer energy drinks to your guests, perfect for boosting energy and focus. Our suppliers provide a variety of energy drinks that are popular in both casual and business settings. RightSupplier connects you with suppliers offering a wide range of energy drink products to complement your beverage offerings.",
                "description_ro" => "Oferă oaspeților tăi băuturi energizante, perfecte pentru un plus de energie și concentrare. Furnizorii noștri oferă o varietate de băuturi energizante populare atât în mediul casual, cât și în cel de afaceri. RightSupplier te conectează cu furnizori care oferă o gamă largă de produse energizante pentru a-ți completa oferta de băuturi."
            ],
            [
                "id"             => 360,
                "description"    => "Provide delicious, healthy smoothies to your guests, made with fresh fruits and vegetables. Our suppliers offer a variety of smoothie options that cater to health-conscious guests. RightSupplier helps you find reliable suppliers offering high-quality smoothie products for your restaurant or café.",
                "description_ro" => "Oferă oaspeților tăi smoothie-uri delicioase și sănătoase, preparate din fructe și legume proaspete. Furnizorii noștri oferă o varietate de opțiuni de smoothie-uri care se adresează oaspeților preocupați de sănătate. RightSupplier te ajută să găsești furnizori de încredere care oferă produse de smoothie de înaltă calitate pentru restaurantul sau cafeneaua ta."
            ],
            [
                "id"             => 361,
                "description"    => "Source high-quality coffee beans and blends to offer your guests a premium coffee experience. From espresso to filter coffee, our suppliers provide the best coffee products for any hospitality setting. RightSupplier connects you with suppliers specializing in high-grade coffee for your café, restaurant, or hotel.",
                "description_ro" => "Achiziționează boabe de cafea și amestecuri de înaltă calitate pentru a oferi oaspeților tăi o experiență de cafea premium. De la espresso la cafea filtrată, furnizorii noștri oferă cele mai bune produse de cafea pentru orice unitate de ospitalitate. RightSupplier te conectează cu furnizori specializați în cafea de calitate superioară pentru cafeneaua, restaurantul sau hotelul tău."
            ],
            [
                "id"             => 362,
                "description"    => "Offer a variety of high-quality teas to your guests, from classic black teas to herbal blends. Our suppliers provide premium tea options to suit any time of day or guest preference. RightSupplier connects you with suppliers offering a wide selection of teas for your hotel, restaurant, or café.",
                "description_ro" => "Oferă oaspeților tăi o varietate de ceaiuri de înaltă calitate, de la ceaiuri negre clasice la amestecuri de plante. Furnizorii noștri oferă opțiuni de ceai premium potrivite pentru orice moment al zilei sau preferință a oaspeților. RightSupplier te conectează cu furnizori care oferă o selecție variată de ceaiuri pentru hotelul, restaurantul sau cafeneaua ta."
            ],
            [
                "id"             => 363,
                "description"    => "Serve a variety of milk-based drinks, from classic lattes and cappuccinos to flavored milk beverages. Our suppliers provide high-quality milk products that ensure rich, creamy beverages your guests will love. RightSupplier helps you find reliable suppliers specializing in milk-based drinks for your hospitality business.",
                "description_ro" => "Servește o varietate de băuturi pe bază de lapte, de la latte și cappuccino clasice la băuturi cu lapte aromatizate. Furnizorii noștri oferă produse lactate de înaltă calitate, care asigură băuturi bogate și cremoase, pe care oaspeții tăi le vor adora. RightSupplier te ajută să găsești furnizori de încredere specializați în băuturi pe bază de lapte pentru afacerea ta din ospitalitate."
            ],
            [
                "id"             => 11,
                "description"    => "Source high-quality pastry ingredients and products for your hotel or restaurant. From puff pastry and croissants to specialty pastries, our suppliers offer premium options that will enhance your dessert menu. RightSupplier connects you with reliable suppliers specializing in all your pastry needs.",
                "description_ro" => "Achiziționează ingrediente și produse de patiserie de înaltă calitate pentru hotelul sau restaurantul tău. De la foietaj și croissante până la produse de patiserie specializate, furnizorii noștri oferă opțiuni premium care vor îmbunătăți meniul tău de deserturi. RightSupplier te conectează cu furnizori de încredere specializați în toate nevoile tale de patiserie."
            ],
            [
                "id"             => 12,
                "description"    => "Offer freshly baked goods with high-quality bakery products, including bread, rolls, and specialty baked items. Our suppliers provide a wide range of bakery options to suit any hospitality setting. RightSupplier connects you with trusted suppliers offering premium bakery products to enhance your menu.",
                "description_ro" => "Oferă produse de panificație proaspăt coapte cu produse de brutărie de înaltă calitate, inclusiv pâine, chifle și produse de panificație specializate. Furnizorii noștri oferă o gamă variată de produse de brutărie potrivite pentru orice unitate de ospitalitate. RightSupplier te conectează cu furnizori de încredere care oferă produse de brutărie premium pentru a-ți îmbunătăți meniul."
            ],
            [
                "id"             => 18,
                "description"    => "Enhance your dessert offerings with a variety of high-quality desserts, including cakes, pastries, and frozen desserts. Our suppliers provide a wide selection of premium desserts to satisfy your guests' sweet cravings. RightSupplier helps you find reliable suppliers for all your dessert needs.",
                "description_ro" => "Îmbunătățește-ți oferta de deserturi cu o varietate de deserturi de înaltă calitate, inclusiv prăjituri, produse de patiserie și deserturi congelate. Furnizorii noștri oferă o gamă variată de deserturi premium care să satisfacă pofta de dulce a oaspeților tăi. RightSupplier te ajută să găsești furnizori de încredere pentru toate nevoile tale de deserturi."
            ],
            [
                "id"             => 20,
                "description"    => "Source a variety of sweeteners, including sugar, honey, and artificial sweeteners, to meet the needs of your hotel or restaurant. Our suppliers provide high-quality sweetening options to suit any preference. RightSupplier connects you with trusted suppliers offering a wide range of sweeteners for your hospitality business.",
                "description_ro" => "Achiziționează o varietate de îndulcitori, inclusiv zahăr, miere și îndulcitori artificiali, pentru a satisface nevoile hotelului sau restaurantului tău. Furnizorii noștri oferă opțiuni de îndulcire de înaltă calitate pentru orice preferință. RightSupplier te conectează cu furnizori de încredere care oferă o gamă variată de îndulcitori pentru afacerea ta din domeniul ospitalității."
            ],
            [
                "id"             => 15,
                "description"    => "Offer your guests a variety of dairy products, including milk, yogurt, and cream. Whether you're serving fresh milk, rich creams, or creamy yogurts, our suppliers provide high-quality dairy products to enhance your offerings. RightSupplier connects you with reliable suppliers for all your milk, yogurt, and cream needs.",
                "description_ro" => "Oferă oaspeților tăi o varietate de produse lactate, inclusiv lapte, iaurt și smântână. Fie că servești lapte proaspăt, smântâni bogate sau iaurturi cremoase, furnizorii noștri oferă produse lactate de înaltă calitate pentru a-ți îmbunătăți oferta. RightSupplier te conectează cu furnizori de încredere pentru toate nevoile tale de lapte, iaurt și smântână."
            ],
            [
                "id"             => 16,
                "description"    => "Enhance your menu with a selection of premium cheeses, from soft cheeses like brie and camembert to hard cheeses like parmesan and cheddar. Our suppliers offer high-quality cheeses that cater to a variety of tastes and culinary uses. RightSupplier helps you find trusted suppliers for your premium cheese needs.",
                "description_ro" => "Îmbunătățește-ți meniul cu o selecție de brânzeturi premium, de la brânzeturi moi precum brie și camembert la brânzeturi tari precum parmezan și cheddar. Furnizorii noștri oferă brânzeturi de înaltă calitate, care satisfac o varietate de gusturi și utilizări culinare. RightSupplier te ajută să găsești furnizori de încredere pentru nevoile tale de brânzeturi premium."
            ],
            [
                "id"             => 19,
                "description"    => "Source fresh, high-quality eggs for your restaurant or hotel. Whether you're serving breakfast dishes or using eggs as key ingredients in your recipes, our suppliers provide a range of egg options, including free-range and organic. RightSupplier connects you with suppliers offering eggs to meet your culinary needs.",
                "description_ro" => "Achiziționează ouă proaspete și de înaltă calitate pentru restaurantul sau hotelul tău. Fie că servești preparate pentru micul dejun sau folosești ouăle ca ingrediente cheie în rețetele tale, furnizorii noștri oferă o gamă variată de opțiuni, inclusiv ouă din ferme libere și organice. RightSupplier te conectează cu furnizori care oferă ouă pentru a satisface nevoile tale culinare."
            ],
            [
                "id"             => 523,
                "description"    => "Provide your guests with high-quality butter and spreadable products, perfect for breakfast dishes, baking, or general culinary use. Our suppliers offer a range of butter and spreads, from traditional butter to margarine and plant-based options. RightSupplier helps you find reliable suppliers for your butter and spreadable product needs.",
                "description_ro" => "Oferă oaspeților tăi unt și produse tartinabile de înaltă calitate, perfecte pentru micul dejun, copt sau pentru utilizare generală în bucătărie. Furnizorii noștri oferă o gamă variată de produse, de la unt tradițional la margarină și opțiuni pe bază de plante. RightSupplier te ajută să găsești furnizori de încredere pentru toate nevoile tale de unt și produse tartinabile."
            ],
            [
                "id"             => 13,
                "description"    => "Source essential grocery items like flour, sugar, and other key ingredients for your kitchen. From baking to cooking, our suppliers offer high-quality products that ensure consistent results. RightSupplier connects you with reliable suppliers for all your flour, sugar, and other ingredient needs.",
                "description_ro" => "Achiziționează articole esențiale precum făină, zahăr și alte ingrediente cheie pentru bucătăria ta. De la coacere la gătit, furnizorii noștri oferă produse de înaltă calitate care asigură rezultate constante. RightSupplier te conectează cu furnizori de încredere pentru toate nevoile tale de făină, zahăr și alte ingrediente."
            ],
            [
                "id"             => 524,
                "description"    => "Offer a variety of pasta and rice options to complement your menu, from traditional pasta to specialty rice varieties like basmati or jasmine. Our suppliers provide high-quality pasta and rice that will elevate your culinary creations. RightSupplier helps you find trusted suppliers for all your pasta and rice needs.",
                "description_ro" => "Oferă o varietate de opțiuni de paste și orez pentru a-ți completa meniul, de la paste tradiționale la soiuri speciale de orez precum basmati sau jasmine. Furnizorii noștri oferă paste și orez de înaltă calitate care vor îmbunătăți creațiile tale culinare. RightSupplier te ajută să găsești furnizori de încredere pentru toate nevoile tale de paste și orez."
            ],
            [
                "id"             => 525,
                "description"    => "Source high-quality oils and vinegars, from olive oil to balsamic vinegar, to enhance your dishes. Whether you're looking for cooking essentials or specialty oils and vinegars for dressings, our suppliers offer premium products to elevate your kitchen. RightSupplier connects you with suppliers for all your oil and vinegar needs.",
                "description_ro" => "Achiziționează uleiuri și oțeturi de înaltă calitate, de la ulei de măsline la oțet balsamic, pentru a-ți îmbunătăți preparatele. Fie că ești în căutarea produselor de bază pentru gătit sau a uleiurilor și oțeturilor speciale pentru dressinguri, furnizorii noștri oferă produse premium care să îți îmbunătățească bucătăria. RightSupplier te conectează cu furnizori pentru toate nevoile tale de ulei și oțet."
            ],
            [
                "id"             => 526,
                "description"    => "Provide your guests with a variety of legumes, from beans and lentils to chickpeas and peas. Our suppliers offer high-quality legumes that are perfect for a wide range of dishes. RightSupplier helps you find reliable suppliers for all your legume needs, ensuring freshness and quality.",
                "description_ro" => "Oferă oaspeților tăi o varietate de leguminoase, de la fasole și linte la năut și mazăre. Furnizorii noștri oferă leguminoase de înaltă calitate, perfecte pentru o gamă largă de preparate. RightSupplier te ajută să găsești furnizori de încredere pentru toate nevoile tale de leguminoase, asigurând prospețime și calitate."
            ],
            [
                "id"             => 527,
                "description"    => "Enhance your dishes with high-quality spices and sauces, from classic herbs and spices to specialty sauces. Our suppliers offer a wide range of products that add flavor and depth to any dish. RightSupplier connects you with trusted suppliers for all your spice and sauce needs.",
                "description_ro" => "Îmbunătățește-ți preparatele cu condimente și sosuri de înaltă calitate, de la ierburi și condimente clasice la sosuri speciale. Furnizorii noștri oferă o gamă largă de produse care adaugă savoare și complexitate oricărui preparat. RightSupplier te conectează cu furnizori de încredere pentru toate nevoile tale de condimente și sosuri."
            ],
            [
                "id"             => 451,
                "description"    => "Source high-quality heating systems designed for efficiency and comfort, perfect for hotels and restaurants. Our suppliers offer a range of heating solutions, from traditional radiators to modern, energy-efficient systems. RightSupplier connects you with reliable suppliers to meet all your heating system needs.",
                "description_ro" => "Achiziționează sisteme de încălzire de înaltă calitate, concepute pentru eficiență și confort, ideale pentru hoteluri și restaurante. Furnizorii noștri oferă o gamă variată de soluții de încălzire, de la radiatoare tradiționale la sisteme moderne, eficiente energetic. RightSupplier te conectează cu furnizori de încredere pentru toate nevoile tale legate de sistemele de încălzire."
            ],
            [
                "id"             => 452,
                "description"    => "Ensure optimal temperature control with high-quality cooling systems for your hotel or restaurant. Our suppliers provide a variety of cooling solutions, from air conditioning units to refrigeration systems, designed for efficiency and comfort. RightSupplier helps you find trusted suppliers for all your cooling system needs.",
                "description_ro" => "Asigură controlul optim al temperaturii cu sisteme de răcire de înaltă calitate pentru hotelul sau restaurantul tău. Furnizorii noștri oferă o varietate de soluții de răcire, de la unități de aer condiționat la sisteme de refrigerare, concepute pentru eficiență și confort. RightSupplier te ajută să găsești furnizori de încredere pentru toate nevoile tale de sisteme de răcire."
            ],
            [
                "id"             => 453,
                "description"    => "Enhance the ambiance and functionality of your hotel or restaurant with professional lighting systems. From decorative to functional lighting, our suppliers offer solutions that meet all your lighting needs. RightSupplier connects you with reliable suppliers offering high-quality lighting systems tailored to your space.",
                "description_ro" => "Îmbunătățește atmosfera și funcționalitatea hotelului sau restaurantului tău cu sisteme de iluminat profesionale. De la iluminat decorativ la funcțional, furnizorii noștri oferă soluții care să răspundă tuturor nevoilor tale de iluminare. RightSupplier te conectează cu furnizori de încredere care oferă sisteme de iluminat de înaltă calitate, adaptate spațiului tău."
            ],
            [
                "id"             => 454,
                "description"    => "Ensure the safety of your guests and property with advanced security systems. Our suppliers provide comprehensive security solutions, from surveillance cameras to alarm systems, tailored to the needs of hotels and restaurants. RightSupplier helps you find trusted suppliers for all your security system needs.",
                "description_ro" => "Asigură siguranța oaspeților și a proprietății tale cu sisteme de securitate avansate. Furnizorii noștri oferă soluții complete de securitate, de la camere de supraveghere la sisteme de alarmă, adaptate nevoilor hotelurilor și restaurantelor. RightSupplier te ajută să găsești furnizori de încredere pentru toate nevoile tale de sisteme de securitate."
            ],
            [
                "id"             => 455,
                "description"    => "Provide excellent sound quality in your hotel or restaurant with high-performance sound systems. Whether for background music, conference rooms, or events, our suppliers offer audio solutions tailored to your needs. RightSupplier connects you with reliable suppliers offering top-tier sound systems for any setting.",
                "description_ro" => "Oferă o calitate excelentă a sunetului în hotelul sau restaurantul tău cu sisteme audio de înaltă performanță. Fie că este vorba de muzică ambientală, săli de conferințe sau evenimente, furnizorii noștri oferă soluții audio adaptate nevoilor tale. RightSupplier te conectează cu furnizori de încredere care oferă sisteme de sunet de top pentru orice spațiu."
            ],
            [
                "id"             => 456,
                "description"    => "Control and monitor access to your property with advanced access systems. From keycard entry systems to biometric solutions, our suppliers provide high-quality access control systems designed for hotels and restaurants. RightSupplier helps you find trusted suppliers for all your access system needs.",
                "description_ro" => "Controlează și monitorizează accesul în proprietatea ta cu sisteme avansate de acces. De la sisteme de acces cu card până la soluții biometrice, furnizorii noștri oferă sisteme de control al accesului de înaltă calitate, concepute pentru hoteluri și restaurante. RightSupplier te ajută să găsești furnizori de încredere pentru toate nevoile tale legate de sistemele de acces."
            ],
            [
                "id"             => 473,
                "description"    => "Optimize hotel operations with advanced property management systems (PMS). Our suppliers offer PMS solutions that streamline reservations, guest check-ins, billing, and more, making hotel management efficient and seamless. RightSupplier connects you with trusted suppliers offering high-quality property management systems for your business.",
                "description_ro" => "Optimizează operațiunile hotelului cu sisteme avansate de management al proprietății (PMS). Furnizorii noștri oferă soluții PMS care eficientizează rezervările, check-in-urile oaspeților, facturarea și multe altele, făcând managementul hotelier eficient și fără probleme. RightSupplier te conectează cu furnizori de încredere care oferă sisteme de management al proprietății de înaltă calitate pentru afacerea ta."
            ],
            [
                "id"             => 474,
                "description"    => "Streamline transactions with modern Point of Sale (POS) systems tailored to the needs of hotels and restaurants. Our suppliers offer POS systems that facilitate easy payments, order management, and reporting, improving customer experience and operational efficiency. RightSupplier connects you with reliable suppliers for your POS system needs.",
                "description_ro" => "Simplifică tranzacțiile cu sisteme moderne de Point of Sale (POS) adaptate nevoilor hotelurilor și restaurantelor. Furnizorii noștri oferă sisteme POS care facilitează plățile, gestionarea comenzilor și raportarea, îmbunătățind experiența clienților și eficiența operațională. RightSupplier te conectează cu furnizori de încredere pentru nevoile tale legate de sistemele POS."
            ],
            [
                "id"             => 475,
                "description"    => "Enhance your booking process with advanced booking systems designed for hotels and restaurants. From online reservations to real-time availability tracking, our suppliers offer solutions that improve customer experience and streamline management. RightSupplier helps you find trusted suppliers for all your booking system needs.",
                "description_ro" => "Îmbunătățește procesul de rezervare cu sisteme avansate de booking, concepute pentru hoteluri și restaurante. De la rezervări online la urmărirea disponibilității în timp real, furnizorii noștri oferă soluții care îmbunătățesc experiența clienților și eficientizează managementul. RightSupplier te ajută să găsești furnizori de încredere pentru toate nevoile tale legate de sistemele de rezervare."
            ],
            [
                "id"             => 476,
                "description"    => "Manage your guest interactions more effectively with Customer Relationship Management (CRM) systems tailored to the hospitality industry. Our suppliers offer CRM solutions that help you build stronger relationships with your guests, track preferences, and enhance service. RightSupplier connects you with reliable CRM system suppliers for your business.",
                "description_ro" => "Gestionează interacțiunile cu oaspeții tăi mai eficient cu sisteme de gestionare a relațiilor cu clienții (CRM), adaptate industriei ospitalității. Furnizorii noștri oferă soluții CRM care te ajută să construiești relații mai puternice cu oaspeții, să urmărești preferințele acestora și să îmbunătățești serviciile. RightSupplier te conectează cu furnizori de CRM de încredere pentru afacerea ta."
            ],
            [
                "id"             => 477,
                "description"    => "Keep track of your stock with inventory management systems designed for hotels and restaurants. Our suppliers offer inventory solutions that help you manage stock levels, reduce waste, and optimize ordering processes. RightSupplier helps you find suppliers specializing in inventory management systems for your business.",
                "description_ro" => "Monitorizează stocurile cu sisteme de gestionare a inventarului concepute pentru hoteluri și restaurante. Furnizorii noștri oferă soluții de gestionare a inventarului care te ajută să controlezi nivelurile stocurilor, să reduci risipa și să optimizezi procesele de comandă. RightSupplier te ajută să găsești furnizori specializați în sisteme de gestionare a inventarului pentru afacerea ta."
            ],
            [
                "id"             => 478,
                "description"    => "Upgrade your guest experience with digital menu and ordering systems. Our suppliers offer solutions that allow your guests to view menus, place orders, and make payments from their devices, making the dining experience seamless. RightSupplier connects you with reliable suppliers for all your digital menu and ordering system needs.",
                "description_ro" => "Îmbunătățește experiența oaspeților cu sisteme digitale de meniu și comandă. Furnizorii noștri oferă soluții care permit oaspeților tăi să vizualizeze meniurile, să plaseze comenzi și să efectueze plăți de pe dispozitivele lor, făcând experiența de luat masa fluidă. RightSupplier te conectează cu furnizori de încredere pentru toate nevoile tale legate de meniuri și sisteme digitale de comandă."
            ],
            [
                "id"             => 479,
                "description"    => "Simplify financial management with specialized systems designed for hotels and restaurants. From budgeting to expense tracking and reporting, our suppliers provide financial management solutions that enhance operational efficiency. RightSupplier helps you find trusted suppliers for your financial management system needs.",
                "description_ro" => "Simplifică gestionarea financiară cu sisteme specializate pentru hoteluri și restaurante. De la bugetare la urmărirea cheltuielilor și raportare, furnizorii noștri oferă soluții de gestionare financiară care îmbunătățesc eficiența operațională. RightSupplier te ajută să găsești furnizori de încredere pentru nevoile tale legate de sistemele de gestionare financiară."
            ],
            [
                "id"             => 480,
                "description"    => "Gain valuable insights with marketing and analytics systems that help you track performance, optimize campaigns, and understand guest preferences. Our suppliers offer solutions tailored to the hospitality industry to improve marketing efforts. RightSupplier connects you with reliable suppliers for all your marketing and analytics system needs.",
                "description_ro" => "Obține informații valoroase cu sisteme de marketing și analiză care te ajută să urmărești performanța, să optimizezi campaniile și să înțelegi preferințele oaspeților. Furnizorii noștri oferă soluții adaptate industriei ospitalității pentru a îmbunătăți eforturile tale de marketing. RightSupplier te conectează cu furnizori de încredere pentru toate nevoile tale de sisteme de marketing și analiză."
            ],
            [
                "id"             => 481,
                "description"    => "Manage your workforce more effectively with employee scheduling systems designed for the hospitality industry. From shift scheduling to time tracking, our suppliers provide solutions that simplify workforce management. RightSupplier helps you find trusted suppliers for all your employee scheduling system needs.",
                "description_ro" => "Gestionează-ți forța de muncă mai eficient cu sisteme de planificare a programului angajaților, concepute pentru industria ospitalității. De la programarea turelor la urmărirea timpului de lucru, furnizorii noștri oferă soluții care simplifică managementul forței de muncă. RightSupplier te ajută să găsești furnizori de încredere pentru toate nevoile tale legate de sistemele de planificare a programului angajaților."
            ],
            [
                "id"             => 482,
                "description"    => "Ensure compliance with health and safety regulations using specialized systems designed for the hospitality industry. Our suppliers provide solutions that help you manage inspections, audits, and compliance tracking efficiently. RightSupplier connects you with reliable suppliers for your health and safety compliance system needs.",
                "description_ro" => "Asigură-te că respecți reglementările de sănătate și siguranță cu sisteme specializate pentru industria ospitalității. Furnizorii noștri oferă soluții care te ajută să gestionezi inspecțiile, auditurile și urmărirea conformității într-un mod eficient. RightSupplier te conectează cu furnizori de încredere pentru toate nevoile tale legate de sistemele de conformitate în sănătate și siguranță."
            ],
            [
                "id"             => 483,
                "description"    => "Streamline your operations with Enterprise Resource Planning (ERP) systems designed for the hospitality industry. From financials and inventory to HR and customer management, our suppliers offer ERP solutions that integrate all aspects of your business. RightSupplier helps you find trusted suppliers for your ERP system needs.",
                "description_ro" => "Optimizează-ți operațiunile cu sisteme de planificare a resurselor întreprinderii (ERP), concepute pentru industria ospitalității. De la finanțe și inventar la HR și managementul clienților, furnizorii noștri oferă soluții ERP care integrează toate aspectele afacerii tale. RightSupplier te ajută să găsești furnizori de încredere pentru toate nevoile tale legate de sistemele ERP."
            ],
            [
                "id"             => 457,
                "description"    => "Ensure your equipment stays in top working condition with professional equipment repair services. Our suppliers offer timely and reliable repair solutions for a wide range of hotel and restaurant equipment. RightSupplier connects you with trusted service providers to keep your operations running smoothly.",
                "description_ro" => "Asigură-te că echipamentele tale funcționează optim cu servicii profesionale de reparații. Furnizorii noștri oferă soluții rapide și fiabile pentru repararea unei game largi de echipamente hoteliere și de restaurant. RightSupplier te conectează cu furnizori de servicii de încredere pentru a menține operațiunile tale fără probleme."
            ],
            [
                "id"             => 458,
                "description"    => "Offer seamless transport for your guests with passenger transport services. From airport shuttles to local transportation, our suppliers provide reliable and comfortable solutions tailored to the needs of hotels and restaurants. RightSupplier connects you with top passenger transport service providers.",
                "description_ro" => "Oferă oaspeților tăi transport fără probleme cu servicii de transport pentru pasageri. De la transferuri aeroportuare la transport local, furnizorii noștri oferă soluții fiabile și confortabile, adaptate nevoilor hotelurilor și restaurantelor. RightSupplier te conectează cu cei mai buni furnizori de servicii de transport pentru pasageri."
            ],
            [
                "id"             => 459,
                "description"    => "Ensure efficient supply chain management with professional logistics services. Our suppliers offer tailored logistics solutions that help streamline deliveries and inventory management for hotels and restaurants. RightSupplier connects you with trusted logistics service providers to meet your operational needs.",
                "description_ro" => "Asigură gestionarea eficientă a lanțului de aprovizionare cu servicii profesionale de logistică. Furnizorii noștri oferă soluții de logistică personalizate care ajută la eficientizarea livrărilor și gestionarea inventarului pentru hoteluri și restaurante. RightSupplier te conectează cu furnizori de servicii logistice de încredere pentru a-ți satisface nevoile operaționale."
            ],
            [
                "id"             => 460,
                "description"    => "Provide your guests with convenient rental car services, from standard rentals to luxury options. Our suppliers offer a variety of vehicles to suit your guests' needs, whether for business or leisure. RightSupplier connects you with reliable rental car service providers for your hotel or restaurant.",
                "description_ro" => "Oferă oaspeților tăi servicii convenabile de închirieri auto, de la închirieri standard la opțiuni de lux. Furnizorii noștri oferă o varietate de vehicule care să corespundă nevoilor oaspeților tăi, fie pentru afaceri, fie pentru recreere. RightSupplier te conectează cu furnizori de închirieri auto de încredere pentru hotelul sau restaurantul tău."
            ],
            [
                "id"             => 461,
                "description"    => "Enhance your events or daily operations with high-quality catering services. Our suppliers provide full-service catering solutions, from food preparation to delivery, tailored to meet the specific needs of your hotel or restaurant. RightSupplier connects you with professional catering service providers.",
                "description_ro" => "Îmbunătățește-ți evenimentele sau operațiunile zilnice cu servicii de catering de înaltă calitate. Furnizorii noștri oferă soluții complete de catering, de la prepararea mâncării până la livrare, adaptate nevoilor specifice ale hotelului sau restaurantului tău. RightSupplier te conectează cu furnizori profesioniști de servicii de catering."
            ],
            [
                "id"             => 462,
                "description"    => "Ensure timely and efficient transport of goods with professional freight transport services. Our suppliers offer reliable logistics solutions to help you manage your hotel or restaurant's supply chain effectively. RightSupplier connects you with trusted freight transport service providers.",
                "description_ro" => "Asigură transportul eficient și la timp al bunurilor cu servicii profesionale de transport de marfă. Furnizorii noștri oferă soluții logistice fiabile pentru a te ajuta să gestionezi eficient lanțul de aprovizionare al hotelului sau restaurantului tău. RightSupplier te conectează cu furnizori de încredere de servicii de transport de marfă."
            ],
            [
                "id"             => 463,
                "description"    => "Provide fast and reliable delivery services to meet the demands of your hotel or restaurant. Our suppliers offer professional delivery solutions, ensuring your products reach their destination safely and on time. RightSupplier connects you with trusted delivery service providers for your business.",
                "description_ro" => "Oferă servicii de livrare rapide și fiabile pentru a satisface cerințele hotelului sau restaurantului tău. Furnizorii noștri oferă soluții profesionale de livrare, asigurând că produsele tale ajung la destinație în siguranță și la timp. RightSupplier te conectează cu furnizori de încredere de servicii de livrare pentru afacerea ta."
            ],
            [
                "id"             => 464,
                "description"    => "Offer a wide range of tourism services, from guided tours to travel packages, to enhance your guests' experiences. Our suppliers provide professional tourism services tailored to the needs of hotels and restaurants. RightSupplier connects you with reliable tourism service providers to enrich your guest offerings.",
                "description_ro" => "Oferă o gamă largă de servicii turistice, de la tururi ghidate la pachete de călătorie, pentru a îmbunătăți experiențele oaspeților tăi. Furnizorii noștri oferă servicii turistice profesionale, adaptate nevoilor hotelurilor și restaurantelor. RightSupplier te conectează cu furnizori de încredere de servicii turistice pentru a-ți îmbogăți oferta pentru oaspeți."
            ],
            [
                "id"             => 465,
                "description"    => "Transform your space with expert interior design and architecture services. Our suppliers provide creative and functional design solutions tailored to the unique needs of hotels and restaurants. RightSupplier connects you with professional interior design and architecture service providers to elevate your establishment's aesthetic.",
                "description_ro" => "Transformă-ți spațiul cu servicii experte de design interior și arhitectură. Furnizorii noștri oferă soluții creative și funcționale de design, adaptate nevoilor unice ale hotelurilor și restaurantelor. RightSupplier te conectează cu furnizori profesioniști de servicii de design interior și arhitectură pentru a îmbunătăți estetica unității tale."
            ],
            [
                "id"             => 466,
                "description"    => "Enhance your guests' relaxation with professional spa and wellness services. Our suppliers offer a range of services, from massages to holistic therapies, tailored to the needs of hotels and resorts. RightSupplier connects you with trusted spa and wellness service providers to elevate your guest experience.",
                "description_ro" => "Îmbunătățește relaxarea oaspeților tăi cu servicii profesionale de spa și wellness. Furnizorii noștri oferă o gamă variată de servicii, de la masaje la terapii holistice, adaptate nevoilor hotelurilor și resorturilor. RightSupplier te conectează cu furnizori de încredere de servicii de spa și wellness pentru a îmbunătăți experiența oaspeților tăi."
            ],
            [
                "id"             => 467,
                "description"    => "Boost your business's visibility with expert branding and marketing services. Our suppliers offer tailored solutions, from logo design to full marketing campaigns, to help you stand out in the competitive hospitality industry. RightSupplier connects you with professional branding and marketing service providers.",
                "description_ro" => "Crește vizibilitatea afacerii tale cu servicii experte de branding și marketing. Furnizorii noștri oferă soluții personalizate, de la design de logo până la campanii de marketing complete, pentru a te ajuta să te evidențiezi în industria ospitalității. RightSupplier te conectează cu furnizori profesioniști de servicii de branding și marketing."
            ],
            [
                "id"             => 469,
                "description"    => "Improve your business operations with expert consulting services tailored to the hospitality industry. From operational strategies to financial planning, our suppliers offer consulting solutions to optimize your hotel or restaurant. RightSupplier connects you with trusted consulting service providers.",
                "description_ro" => "Îmbunătățește operațiunile afacerii tale cu servicii de consultanță experte, adaptate industriei ospitalității. De la strategii operaționale la planificare financiară, furnizorii noștri oferă soluții de consultanță pentru a optimiza hotelul sau restaurantul tău. RightSupplier te conectează cu furnizori de încredere de servicii de consultanță."
            ],
            [
                "id"             => 470,
                "description"    => "Provide engaging entertainment and recreation services to enhance your guests' experiences. Our suppliers offer a variety of services, from live performances to recreational activities, tailored to hotels and resorts. RightSupplier connects you with reliable entertainment and recreation service providers.",
                "description_ro" => "Oferă servicii de divertisment și recreere captivante pentru a îmbunătăți experiențele oaspeților tăi. Furnizorii noștri oferă o varietate de servicii, de la spectacole live la activități recreative, adaptate hotelurilor și resorturilor. RightSupplier te conectează cu furnizori de încredere de servicii de divertisment și recreere."
            ],
            [
                "id"             => 471,
                "description"    => "Ensure fast and reliable internet services for your guests with advanced connection and technology solutions. Our suppliers offer a range of internet services, from high-speed connections to comprehensive IT support. RightSupplier connects you with trusted internet service providers for your hotel or restaurant.",
                "description_ro" => "Asigură servicii de internet rapide și fiabile pentru oaspeții tăi, cu soluții avansate de conexiune și tehnologie. Furnizorii noștri oferă o gamă variată de servicii de internet, de la conexiuni de mare viteză la suport IT complet. RightSupplier te conectează cu furnizori de încredere de servicii de internet pentru hotelul sau restaurantul tău."
            ],
            [
                "id"             => 472,
                "description"    => "Enhance staff performance with professional trainer services. Our suppliers offer customized training programs for hotel and restaurant staff, improving service quality and operational efficiency. RightSupplier connects you with expert trainers to elevate your team's skills and performance.",
                "description_ro" => "Îmbunătățește performanța personalului cu servicii profesionale de training. Furnizorii noștri oferă programe de formare personalizate pentru personalul din hoteluri și restaurante, îmbunătățind calitatea serviciilor și eficiența operațională. RightSupplier te conectează cu formatori experți pentru a îmbunătăți abilitățile și performanțele echipei tale."
            ],
            [
                "id"             => 529,
                "description"    => "Plan unforgettable events with professional event planning services. Our suppliers offer comprehensive planning solutions, from corporate meetings to weddings, tailored to the hospitality industry. RightSupplier connects you with trusted event planning service providers to create memorable experiences.",
                "description_ro" => "Planifică evenimente de neuitat cu servicii profesionale de planificare a evenimentelor. Furnizorii noștri oferă soluții complete de planificare, de la întâlniri corporative la nunți, adaptate industriei ospitalității. RightSupplier te conectează cu furnizori de încredere de servicii de planificare a evenimentelor pentru a crea experiențe memorabile."
            ],
            [
                "id"             => 484,
                "description"    => "Ensure a clean and safe environment with high-quality disinfectants. Our suppliers offer a range of disinfectant solutions that eliminate germs and bacteria, essential for hotels and restaurants. RightSupplier connects you with trusted suppliers for all your disinfectant needs.",
                "description_ro" => "Asigură un mediu curat și sigur cu dezinfectanți de înaltă calitate. Furnizorii noștri oferă o gamă de soluții dezinfectante care elimină germenii și bacteriile, esențiale pentru hoteluri și restaurante. RightSupplier te conectează cu furnizori de încredere pentru toate nevoile tale de dezinfectanți."
            ],
            [
                "id"             => 485,
                "description"    => "Keep all surfaces spotless with multi-surface cleaners that are effective and safe for use in hospitality settings. Our suppliers provide versatile cleaning solutions for a variety of surfaces. RightSupplier helps you find reliable suppliers for your multi-surface cleaning needs.",
                "description_ro" => "Păstrează toate suprafețele impecabile cu soluții de curățare multi-suprafețe, eficiente și sigure pentru utilizare în domeniul ospitalității. Furnizorii noștri oferă soluții de curățare versatile pentru o varietate de suprafețe. RightSupplier te ajută să găsești furnizori de încredere pentru toate nevoile tale de curățare multi-suprafețe."
            ],
            [
                "id"             => 486,
                "description"    => "Maintain clean and polished floors with specialized floor cleaning solutions. From tiles to hardwood, our suppliers offer products that ensure floors remain spotless and safe for guests. RightSupplier connects you with suppliers offering high-quality floor cleaning solutions.",
                "description_ro" => "Menține podelele curate și strălucitoare cu soluții specializate de curățare a podelelor. De la gresie la lemn masiv, furnizorii noștri oferă produse care asigură podele impecabile și sigure pentru oaspeți. RightSupplier te conectează cu furnizori care oferă soluții de curățare a podelelor de înaltă calitate."
            ],
            [
                "id"             => 487,
                "description"    => "Ensure crystal-clear windows and mirrors with high-performance glass and window cleaners. Our suppliers offer cleaning solutions that remove smudges, streaks, and dirt for a spotless finish. RightSupplier helps you find trusted suppliers for all your glass and window cleaning needs.",
                "description_ro" => "Asigură geamuri și oglinzi perfect curate cu soluții performante de curățare a sticlei și ferestrelor. Furnizorii noștri oferă soluții de curățare care elimină petele, urmele și murdăria pentru un finisaj impecabil. RightSupplier te ajută să găsești furnizori de încredere pentru toate nevoile tale de curățare a sticlei și ferestrelor."
            ],
            [
                "id"             => 488,
                "description"    => "Maintain a hygienic environment in restrooms with top-quality restroom cleaning supplies. Our suppliers provide solutions designed to keep restrooms clean, disinfected, and fresh for guests. RightSupplier connects you with reliable suppliers offering restroom cleaning products.",
                "description_ro" => "Menține un mediu igienic în toalete cu produse de curățare de înaltă calitate pentru băi. Furnizorii noștri oferă soluții concepute pentru a menține toaletele curate, dezinfectate și proaspete pentru oaspeți. RightSupplier te conectează cu furnizori de încredere care oferă produse de curățare pentru băi."
            ],
            [
                "id"             => 489,
                "description"    => "Equip your cleaning staff with the right tools to ensure efficient and thorough cleaning. Our suppliers offer a wide range of cleaning tools, from mops and brooms to specialized equipment. RightSupplier helps you find trusted suppliers for all your cleaning tool needs.",
                "description_ro" => "Echipează personalul de curățenie cu uneltele potrivite pentru a asigura o curățare eficientă și completă. Furnizorii noștri oferă o gamă largă de unelte de curățare, de la mopuri și mături la echipamente specializate. RightSupplier te ajută să găsești furnizori de încredere pentru toate nevoile tale de unelte de curățare."
            ],
            [
                "id"             => 490,
                "description"    => "Keep your laundry fresh and clean with high-quality laundry detergents. Our suppliers offer a variety of detergents designed for hospitality, ensuring that linens, towels, and uniforms are thoroughly cleaned and maintained. RightSupplier connects you with suppliers for all your laundry detergent needs.",
                "description_ro" => "Păstrează rufele proaspete și curate cu detergenți de rufe de înaltă calitate. Furnizorii noștri oferă o varietate de detergenți concepuți pentru ospitalitate, asigurând că lenjeriile, prosoapele și uniformele sunt curățate și întreținute corespunzător. RightSupplier te conectează cu furnizori pentru toate nevoile tale de detergenți de rufe."
            ],
            [
                "id"             => 375,
                "description"    => "Ensure a strong and durable structure with high-quality foundation and wall materials. Our suppliers provide essential materials for building solid foundations and walls, tailored to meet the needs of hotels and restaurants. RightSupplier connects you with trusted suppliers for all your foundation and wall material needs.",
                "description_ro" => "Asigură o structură solidă și durabilă cu materiale de fundație și pereți de înaltă calitate. Furnizorii noștri oferă materiale esențiale pentru construcția unor fundații și pereți solizi, adaptate nevoilor hotelurilor și restaurantelor. RightSupplier te conectează cu furnizori de încredere pentru toate nevoile tale de materiale pentru fundații și pereți."
            ],
            [
                "id"             => 376,
                "description"    => "Source premium steel and metal materials for your construction and renovation projects. Our suppliers offer high-quality metals essential for structural integrity and durability. RightSupplier helps you find reliable suppliers for steel and metal products tailored to hospitality construction needs.",
                "description_ro" => "Achiziționează materiale premium din oțel și metale pentru proiectele tale de construcție și renovare. Furnizorii noștri oferă metale de înaltă calitate, esențiale pentru integritatea structurală și durabilitate. RightSupplier te ajută să găsești furnizori de încredere pentru produse din oțel și metale, adaptate nevoilor de construcție din ospitalitate."
            ],
            [
                "id"             => 377,
                "description"    => "Use high-quality wood and wood materials in your construction and design projects. From hardwood to engineered wood, our suppliers offer a variety of wood products to suit your needs. RightSupplier connects you with trusted suppliers for all your wood and wood material requirements.",
                "description_ro" => "Folosește lemn și materiale din lemn de înaltă calitate în proiectele tale de construcție și design. De la lemn masiv la lemn stratificat, furnizorii noștri oferă o varietate de produse din lemn pentru a satisface nevoile tale. RightSupplier te conectează cu furnizori de încredere pentru toate cerințele tale legate de lemn și materiale din lemn."
            ],
            [
                "id"             => 378,
                "description"    => "Protect your building with durable roofing materials designed for weather resistance and longevity. Our suppliers offer a wide range of roofing solutions, from tiles to metal roofing, to suit various architectural needs. RightSupplier helps you find reliable suppliers for all your roofing material needs.",
                "description_ro" => "Protejează-ți clădirea cu materiale de acoperiș durabile, concepute pentru rezistența la intemperii și longevitate. Furnizorii noștri oferă o gamă largă de soluții pentru acoperișuri, de la țigle la acoperișuri metalice, potrivite pentru diverse nevoi arhitecturale. RightSupplier te ajută să găsești furnizori de încredere pentru toate nevoile tale de materiale pentru acoperiș."
            ],
            [
                "id"             => 379,
                "description"    => "Improve your building's energy efficiency with top-grade insulating materials. Our suppliers provide insulation solutions that help maintain comfortable temperatures and reduce energy consumption. RightSupplier connects you with trusted suppliers for all your insulation material needs.",
                "description_ro" => "Îmbunătățește eficiența energetică a clădirii tale cu materiale izolatoare de calitate superioară. Furnizorii noștri oferă soluții de izolare care ajută la menținerea temperaturilor confortabile și la reducerea consumului de energie. RightSupplier te conectează cu furnizori de încredere pentru toate nevoile tale de materiale izolatoare."
            ],
            [
                "id"             => 380,
                "description"    => "Ensure safe and reliable electrical installations with high-quality electrical materials. Our suppliers offer everything from wiring to circuit breakers, tailored to the needs of hotels and restaurants. RightSupplier helps you find reliable suppliers for all your electrical and installation material needs.",
                "description_ro" => "Asigură instalații electrice sigure și fiabile cu materiale electrice de înaltă calitate. Furnizorii noștri oferă totul, de la cabluri la întrerupătoare, adaptate nevoilor hotelurilor și restaurantelor. RightSupplier te ajută să găsești furnizori de încredere pentru toate nevoile tale de materiale electrice și de instalații."
            ],
            [
                "id"             => 381,
                "description"    => "Build durable roads and infrastructure with high-quality materials tailored to hospitality projects. Our suppliers offer solutions for roads, parking lots, and other infrastructure needs. RightSupplier connects you with trusted suppliers to ensure smooth and long-lasting construction.",
                "description_ro" => "Construiește drumuri și infrastructuri durabile cu materiale de înaltă calitate, adaptate proiectelor de ospitalitate. Furnizorii noștri oferă soluții pentru drumuri, parcări și alte nevoi de infrastructură. RightSupplier te conectează cu furnizori de încredere pentru a asigura o construcție durabilă și eficientă."
            ],
            [
                "id"             => 382,
                "description"    => "Use premium glass materials in your construction and renovation projects. From windows to partitions, our suppliers offer a variety of glass products tailored to architectural and functional needs. RightSupplier helps you find reliable suppliers for all your glass material requirements.",
                "description_ro" => "Folosește materiale din sticlă de înaltă calitate în proiectele tale de construcție și renovare. De la ferestre la pereți despărțitori, furnizorii noștri oferă o varietate de produse din sticlă, adaptate nevoilor arhitecturale și funcționale. RightSupplier te ajută să găsești furnizori de încredere pentru toate cerințele tale legate de materiale din sticlă."
            ],
            [
                "id"             => 383,
                "description"    => "Achieve a polished look for your project with high-quality finishing materials. Our suppliers provide a range of finishing solutions, including tiles, trims, and moldings, to give your hotel or restaurant a refined appearance. RightSupplier connects you with suppliers for all your finishing material needs.",
                "description_ro" => "Obține un aspect finisat pentru proiectul tău cu materiale de finisare de înaltă calitate. Furnizorii noștri oferă o gamă variată de soluții de finisare, inclusiv plăci, profile și ornamente, pentru a oferi hotelului sau restaurantului tău un aspect rafinat. RightSupplier te conectează cu furnizori pentru toate nevoile tale legate de materiale de finisare."
            ],
            [
                "id"             => 384,
                "description"    => "Install efficient and reliable sanitary systems with top-quality sanitary installations. Our suppliers offer a wide range of products, from faucets to plumbing fixtures, to ensure smooth operation in hospitality environments. RightSupplier helps you find trusted suppliers for all your sanitary installation needs.",
                "description_ro" => "Instalează sisteme sanitare eficiente și fiabile cu instalații sanitare de înaltă calitate. Furnizorii noștri oferă o gamă largă de produse, de la robinete la instalații de instalații sanitare, pentru a asigura o funcționare fără probleme în mediile de ospitalitate. RightSupplier te ajută să găsești furnizori de încredere pentru toate nevoile tale legate de instalații sanitare."
            ],
            [
                "id"             => 385,
                "description"    => "Create a fresh and appealing look with high-quality paint. Our suppliers offer a wide range of paint products, from interior to exterior options, designed to suit the unique needs of hotels and restaurants. RightSupplier connects you with trusted suppliers for all your painting needs.",
                "description_ro" => "Creează un aspect proaspăt și atractiv cu vopsea de înaltă calitate. Furnizorii noștri oferă o gamă variată de produse de vopsea, de la opțiuni de interior la exterior, concepute pentru a răspunde nevoilor unice ale hotelurilor și restaurantelor. RightSupplier te conectează cu furnizori de încredere pentru toate nevoile tale legate de vopsire."
            ]
        ];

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
