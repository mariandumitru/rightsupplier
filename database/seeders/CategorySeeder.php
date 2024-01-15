<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = $this->getCategories();

        foreach ($categories as $name => $category) {
            $newCategory = Category::create(
                [
                    'name'        => $name,
                    'description' => $category['description'],
                    'image_url'   => $category['image_url'],
                ]
            );

            foreach ($category['products'] as $product) {
                Subcategory::create(
                    [
                        'category_id' => $newCategory->id,
                        'name' => $product['name'],
                        'description' => $product['description'],
                        'image_url' => $product['image_url'],
                    ]
                );
            }
        }
    }

    private function getCategories(): array
    {
        return [
            'Construction & Infrastructure Products' => [
                'products'    => [
                    [
                        'name'        => 'Concrete Mixers',
                        'description' => 'High-capacity mixers for efficient concrete mixing.',
                        'image_url'   => 'concrete_mixers_image_url_here',
                    ],
                    [
                        'name'        => 'Structural Steel',
                        'description' => 'Durable and versatile steel used in building structures.',
                        'image_url'   => 'structural_steel_image_url_here',
                    ],
                    [
                        'name'        => 'Earth Movers',
                        'description' => 'Robust machinery for earthmoving tasks in construction.',
                        'image_url'   => 'earth_movers_image_url_here',
                    ],
                    [
                        'name'        => 'Safety Equipment',
                        'description' => 'Essential gear to ensure safety at construction sites.',
                        'image_url'   => 'safety_equipment_image_url_here',
                    ],
                    [
                        'name'        => 'Power Tools',
                        'description' => 'Various power tools used for construction purposes.',
                        'image_url'   => 'power_tools_image_url_here',
                    ],
                    [
                        'name'        => 'Construction Vehicles',
                        'description' => 'Heavy-duty vehicles for transportation and construction tasks.',
                        'image_url'   => 'construction_vehicles_image_url_here',
                    ],
                    [
                        'name'        => 'Scaffolding Systems',
                        'description' => 'Secure and reliable scaffolding for construction work at heights.',
                        'image_url'   => 'scaffolding_systems_image_url_here',
                    ],
                    [
                        'name'        => 'Electrical Supplies',
                        'description' => 'Wide range of electrical components for building infrastructure.',
                        'image_url'   => 'electrical_supplies_image_url_here',
                    ],
                    [
                        'name'        => 'Plumbing Materials',
                        'description' => 'Comprehensive range of plumbing tools and materials.',
                        'image_url'   => 'plumbing_materials_image_url_here',
                    ],
                    [
                        'name'        => 'Flooring and Tiles',
                        'description' => 'High-quality flooring and tiles for interior and exterior use.',
                        'image_url'   => 'flooring_and_tiles_image_url_here',
                    ],
                ],
                'description' => 'Discover suppliers providing state-of-the-art construction and infrastructure products.',
                'image_url'   => 'https://t4.ftcdn.net/jpg/04/04/83/61/240_F_404836173_VgIflrb6dSDFxy3GP9srqWm6ZKkTY7iu.jpg',
            ],
            'Construction & Infrastructure Services' => [
                'products'    => [
                    [
                        'name'        => 'Architectural Design',
                        'description' => 'Professional architectural design services for modern construction projects.',
                        'image_url'   => 'architectural_design_image_url_here',
                    ],
                    [
                        'name'        => 'Engineering Consultancy',
                        'description' => 'Expert engineering consulting for infrastructure development.',
                        'image_url'   => 'engineering_consultancy_image_url_here',
                    ],
                    [
                        'name'        => 'Project Management',
                        'description' => 'Comprehensive management solutions for construction projects.',
                        'image_url'   => 'project_management_image_url_here',
                    ],
                    [
                        'name'        => 'Construction Contracting',
                        'description' => 'Reliable contracting services for all types of construction works.',
                        'image_url'   => 'construction_contracting_image_url_here',
                    ],
                    [
                        'name'        => 'Site Surveying',
                        'description' => 'Detailed site surveying services for accurate project planning.',
                        'image_url'   => 'site_surveying_image_url_here',
                    ],
                    [
                        'name'        => 'Material Supply',
                        'description' => 'Supply of high-quality materials for construction projects.',
                        'image_url'   => 'material_supply_image_url_here',
                    ],
                    [
                        'name'        => 'Safety Training',
                        'description' => 'Safety training programs for construction personnel.',
                        'image_url'   => 'safety_training_image_url_here',
                    ],
                    [
                        'name'        => 'Legal and Regulatory Compliance',
                        'description' => 'Assistance with legal and regulatory aspects of construction.',
                        'image_url'   => 'legal_regulatory_compliance_image_url_here',
                    ],
                    [
                        'name'        => 'Environmental Impact Assessment',
                        'description' => 'Evaluations and assessments of environmental impacts of construction projects.',
                        'image_url'   => 'environmental_impact_assessment_image_url_here',
                    ],
                    [
                        'name'        => 'Demolition Services',
                        'description' => 'Controlled and safe demolition services for outdated structures.',
                        'image_url'   => 'demolition_services_image_url_here',
                    ],
                ],
                'description' => 'Explore a range of services specialized for construction and infrastructure development.',
                'image_url'   => 'https://t4.ftcdn.net/jpg/04/04/83/61/240_F_404836173_VgIflrb6dSDFxy3GP9srqWm6ZKkTY7iu.jpg',
            ],
            'Furniture & Decor'                      => [
                'products'    => [
                    [
                        'name'        => 'Luxury Sofas',
                        'description' => 'Elegant and comfortable sofas, perfect for upscale living spaces.',
                        'image_url'   => 'luxury_sofas_image_url_here',
                    ],
                    [
                        'name'        => 'Designer Tables',
                        'description' => 'Stylish tables that blend functionality with modern design aesthetics.',
                        'image_url'   => 'designer_tables_image_url_here',
                    ],
                    [
                        'name'        => 'Contemporary Chairs',
                        'description' => 'Chairs with contemporary designs, offering both style and comfort.',
                        'image_url'   => 'contemporary_chairs_image_url_here',
                    ],
                    [
                        'name'        => 'Decorative Lamps',
                        'description' => 'Artistic lamps that enhance the ambiance of any room.',
                        'image_url'   => 'decorative_lamps_image_url_here',
                    ],
                    [
                        'name'        => 'Wall Art',
                        'description' => 'Exquisite wall art pieces that add a touch of elegance to interiors.',
                        'image_url'   => 'wall_art_image_url_here',
                    ],
                    [
                        'name'        => 'Bedroom Sets',
                        'description' => 'Complete bedroom sets for a harmonious and stylish look.',
                        'image_url'   => 'bedroom_sets_image_url_here',
                    ],
                    [
                        'name'        => 'Outdoor Furniture',
                        'description' => 'Durable and stylish furniture designed for outdoor spaces.',
                        'image_url'   => 'outdoor_furniture_image_url_here',
                    ],
                    [
                        'name'        => 'Office Decor',
                        'description' => 'Sophisticated decor items to enhance the professional look of office spaces.',
                        'image_url'   => 'office_decor_image_url_here',
                    ],
                    [
                        'name'        => 'Rugs and Carpets',
                        'description' => 'Luxurious rugs and carpets that add warmth and style to any room.',
                        'image_url'   => 'rugs_and_carpets_image_url_here',
                    ],
                    [
                        'name'        => 'Lighting Fixtures',
                        'description' => 'Innovative lighting fixtures to brighten and beautify spaces.',
                        'image_url'   => 'lighting_fixtures_image_url_here',
                    ],
                ],
                'description' => 'Dive into a world of luxury with suppliers offering chic furniture and decor, ensuring your hotel or restaurant emanates style and comfort.',
                'image_url'   => 'https://t4.ftcdn.net/jpg/00/98/99/81/240_F_98998141_WeRx0GKxKUFcCv13XOqQ1QS4j8bmgxK3.jpg',
            ],
            'Kitchen Equipment'                      => [
                'products'    => [
                    [
                        'name'        => 'Commercial Ovens',
                        'description' => 'High-efficiency ovens designed for commercial kitchens.',
                        'image_url'   => 'commercial_ovens_image_url_here',
                    ],
                    [
                        'name'        => 'Refrigeration Units',
                        'description' => 'Advanced refrigeration units to keep ingredients fresh and well-preserved.',
                        'image_url'   => 'refrigeration_units_image_url_here',
                    ],
                    [
                        'name'        => 'Food Processors',
                        'description' => 'High-capacity food processors for efficient meal preparation.',
                        'image_url'   => 'food_processors_image_url_here',
                    ],
                    [
                        'name'        => 'Cooking Ranges',
                        'description' => 'Versatile cooking ranges suitable for a variety of cooking techniques.',
                        'image_url'   => 'cooking_ranges_image_url_here',
                    ],
                    [
                        'name'        => 'Dishwashing Equipment',
                        'description' => 'Industrial-grade dishwashers for quick and efficient cleaning.',
                        'image_url'   => 'dishwashing_equipment_image_url_here',
                    ],
                    [
                        'name'        => 'Cutlery and Utensils',
                        'description' => 'Durable and stylish cutlery and utensils for professional kitchens.',
                        'image_url'   => 'cutlery_and_utensils_image_url_here',
                    ],
                    [
                        'name'        => 'Mixers and Blenders',
                        'description' => 'High-performance mixers and blenders for diverse kitchen tasks.',
                        'image_url'   => 'mixers_and_blenders_image_url_here',
                    ],
                    [
                        'name'        => 'Grilling Equipment',
                        'description' => 'Premium grilling equipment for perfect barbecues and grilled dishes.',
                        'image_url'   => 'grilling_equipment_image_url_here',
                    ],
                    [
                        'name'        => 'Storage Solutions',
                        'description' => 'Efficient storage solutions for organizing kitchen spaces.',
                        'image_url'   => 'storage_solutions_image_url_here',
                    ],
                    [
                        'name'        => 'Bakery Equipment',
                        'description' => 'Specialized equipment for baking, including mixers and proofing cabinets.',
                        'image_url'   => 'bakery_equipment_image_url_here',
                    ],
                ],
                'description' => 'Equip your kitchen with the latest in culinary technology, from essential cooking appliances to advanced food preparation systems.',
                'image_url'   => 'https://t3.ftcdn.net/jpg/01/00/41/96/240_F_100419619_dewVnel2VXjYdDGaC6FudhS9HTaJcEW6.jpg',
            ],
            'Tableware'                              => [
                'products'    => [
                    [
                        'name'        => 'Fine China Sets',
                        'description' => 'Elegant fine china sets for a luxurious dining experience.',
                        'image_url'   => 'fine_china_sets_image_url_here',
                    ],
                    [
                        'name'        => 'Glassware Collections',
                        'description' => 'Premium glassware collections for all types of beverages.',
                        'image_url'   => 'glassware_collections_image_url_here',
                    ],
                    [
                        'name'        => 'Silverware',
                        'description' => 'Exquisite silverware that adds sophistication to any table setting.',
                        'image_url'   => 'silverware_image_url_here',
                    ],
                    [
                        'name'        => 'Serving Platters',
                        'description' => 'Stylish serving platters for presenting meals attractively.',
                        'image_url'   => 'serving_platters_image_url_here',
                    ],
                    [
                        'name'        => 'Table Linens',
                        'description' => 'High-quality table linens to enhance the dining ambiance.',
                        'image_url'   => 'table_linens_image_url_here',
                    ],
                    [
                        'name'        => 'Cutlery Sets',
                        'description' => 'Durable and elegant cutlery sets for everyday and formal use.',
                        'image_url'   => 'cutlery_sets_image_url_here',
                    ],
                    [
                        'name'        => 'Napkin Rings',
                        'description' => 'Decorative napkin rings for a touch of elegance at the table.',
                        'image_url'   => 'napkin_rings_image_url_here',
                    ],
                    [
                        'name'        => 'Candle Holders',
                        'description' => 'Beautiful candle holders to create a warm and inviting table atmosphere.',
                        'image_url'   => 'candle_holders_image_url_here',
                    ],
                    [
                        'name'        => 'Condiment Sets',
                        'description' => 'Functional and stylish condiment sets for seasoning and sauces.',
                        'image_url'   => 'condiment_sets_image_url_here',
                    ],
                    [
                        'name'        => 'Coasters',
                        'description' => 'Diverse range of coasters to protect surfaces and add a decorative touch.',
                        'image_url'   => 'coasters_image_url_here',
                    ],
                ],
                'description' => 'Enhance your dining experience with our selection of tableware, featuring everything from classic designs to contemporary styles.',
                'image_url'   => 'https://t4.ftcdn.net/jpg/00/98/99/81/240_F_98998141_WeRx0GKxKUFcCv13XOqQ1QS4j8bmgxK3.jpg',
            ],

            'Bedding & Linens'         => [
                'products'    => [
                    [
                        'name'        => 'Luxury Bed Sheets',
                        'description' => 'High-quality bed sheets for a comfortable and luxurious sleep experience.',
                        'image_url'   => 'luxury_bed_sheets_image_url_here',
                    ],
                    [
                        'name'        => 'Duvet Covers',
                        'description' => 'Elegant and cozy duvet covers to enhance bedroom decor.',
                        'image_url'   => 'duvet_covers_image_url_here',
                    ],
                    [
                        'name'        => 'Pillowcases',
                        'description' => 'Soft and durable pillowcases in various styles and colors.',
                        'image_url'   => 'pillowcases_image_url_here',
                    ],
                    [
                        'name'        => 'Comforters',
                        'description' => 'Plush and warm comforters for a restful night’s sleep.',
                        'image_url'   => 'comforters_image_url_here',
                    ],
                    [
                        'name'        => 'Mattress Protectors',
                        'description' => 'High-quality mattress protectors to extend the life of your mattress.',
                        'image_url'   => 'mattress_protectors_image_url_here',
                    ],
                    [
                        'name'        => 'Bedspreads',
                        'description' => 'Beautifully designed bedspreads to add a touch of elegance to any bedroom.',
                        'image_url'   => 'bedspreads_image_url_here',
                    ],
                    [
                        'name'        => 'Throw Blankets',
                        'description' => 'Stylish throw blankets for added warmth and decor.',
                        'image_url'   => 'throw_blankets_image_url_here',
                    ],
                    [
                        'name'        => 'Decorative Pillows',
                        'description' => 'Decorative pillows to complement your bedding and add a cozy touch.',
                        'image_url'   => 'decorative_pillows_image_url_here',
                    ],
                    [
                        'name'        => 'Bath Towels',
                        'description' => 'Luxuriously soft bath towels for a spa-like experience.',
                        'image_url'   => 'bath_towels_image_url_here',
                    ],
                    [
                        'name'        => 'Table Linens',
                        'description' => 'Elegant table linens to enhance your dining experience.',
                        'image_url'   => 'table_linens_image_url_here',
                    ],
                ],
                'description' => 'Discover our exclusive range of bedding and linens, designed to offer comfort, style, and luxury in your personal sanctuary.',
                'image_url'   => 'https://t4.ftcdn.net/jpg/00/98/99/81/240_F_98998141_WeRx0GKxKUFcCv13XOqQ1QS4j8bmgxK3.jpg',
            ],
            'Electronics & Appliances' => [
                'products'    => [
                    [
                        'name'        => 'Commercial Coffee Machines',
                        'description' => 'High-capacity coffee machines ideal for hotels and coffee shops.',
                        'image_url'   => 'commercial_coffee_machines_image_url_here',
                    ],
                    [
                        'name'        => 'Industrial Refrigerators',
                        'description' => 'Large refrigerators designed for the heavy-duty needs of restaurants and hotels.',
                        'image_url'   => 'industrial_refrigerators_image_url_here',
                    ],
                    [
                        'name'        => 'Point of Sale Systems',
                        'description' => 'Efficient POS systems for streamlined operations in hospitality businesses.',
                        'image_url'   => 'point_of_sale_systems_image_url_here',
                    ],
                    [
                        'name'        => 'Commercial Blenders',
                        'description' => 'Robust blenders perfect for making smoothies and other drinks in a busy setting.',
                        'image_url'   => 'commercial_blenders_image_url_here',
                    ],
                    [
                        'name'        => 'Digital Signage Displays',
                        'description' => 'Versatile digital signage solutions for advertising and information display in hotels and restaurants.',
                        'image_url'   => 'digital_signage_displays_image_url_here',
                    ],
                    [
                        'name'        => 'Sound Systems',
                        'description' => 'High-quality sound systems for creating the perfect ambiance in hospitality venues.',
                        'image_url'   => 'sound_systems_image_url_here',
                    ],
                    [
                        'name'        => 'Security Cameras',
                        'description' => 'Advanced security cameras for ensuring safety and security in hospitality settings.',
                        'image_url'   => 'security_cameras_image_url_here',
                    ],
                    [
                        'name'        => 'Smart Thermostats',
                        'description' => 'Energy-efficient smart thermostats for optimal climate control in hotels and restaurants.',
                        'image_url'   => 'smart_thermostats_image_url_here',
                    ],
                    [
                        'name'        => 'LED Lighting Solutions',
                        'description' => 'Energy-saving and aesthetic LED lighting solutions for modern hospitality environments.',
                        'image_url'   => 'led_lighting_solutions_image_url_here',
                    ],
                    [
                        'name'        => 'Commercial Dishwashers',
                        'description' => 'High-performance dishwashers designed for the high volume use of restaurants and hotels.',
                        'image_url'   => 'commercial_dishwashers_image_url_here',
                    ],
                ],
                'description' => 'Explore our range of electronics and appliances specifically designed to meet the demands of hotels, restaurants, and coffee shops, ensuring efficiency and customer satisfaction.',
                'image_url'   => 'https://t4.ftcdn.net/jpg/00/98/99/81/240_F_98998141_WeRx0GKxKUFcCv13XOqQ1QS4j8bmgxK3.jpg',
            ],
            'Food & Beverages'         => [
                'products'    => [
                    [
                        'name'        => 'Gourmet Coffee Beans',
                        'description' => 'Premium coffee beans sourced from the best regions, ideal for coffee shops and hotels.',
                        'image_url'   => 'gourmet_coffee_beans_image_url_here',
                    ],
                    [
                        'name'        => 'Specialty Teas',
                        'description' => 'A selection of fine teas perfect for offering a diverse menu in hospitality venues.',
                        'image_url'   => 'specialty_teas_image_url_here',
                    ],
                    [
                        'name'        => 'Artisanal Breads',
                        'description' => 'Freshly baked artisanal breads, suitable for restaurants and cafes.',
                        'image_url'   => 'artisanal_breads_image_url_here',
                    ],
                    [
                        'name'        => 'Organic Fruits and Vegetables',
                        'description' => 'High-quality organic produce to create healthy and appealing dishes.',
                        'image_url'   => 'organic_fruits_vegetables_image_url_here',
                    ],
                    [
                        'name'        => 'Premium Meats and Seafood',
                        'description' => 'Selection of premium meats and seafood for high-end culinary preparations.',
                        'image_url'   => 'premium_meats_seafood_image_url_here',
                    ],
                    [
                        'name'        => 'Fine Wines and Spirits',
                        'description' => 'Curated collection of fine wines and spirits to enhance the dining experience.',
                        'image_url'   => 'fine_wines_spirits_image_url_here',
                    ],
                    [
                        'name'        => 'Gourmet Sauces and Condiments',
                        'description' => 'Exclusive range of gourmet sauces and condiments to complement various cuisines.',
                        'image_url'   => 'gourmet_sauces_condiments_image_url_here',
                    ],
                    [
                        'name'        => 'Dessert and Pastry Selections',
                        'description' => 'Exquisite dessert and pastry options for a sweet finish to any meal.',
                        'image_url'   => 'dessert_pastry_selections_image_url_here',
                    ],
                    [
                        'name'        => 'Specialty Cheeses',
                        'description' => 'A variety of specialty cheeses, perfect for fine dining experiences.',
                        'image_url'   => 'specialty_cheeses_image_url_here',
                    ],
                    [
                        'name'        => 'Health and Wellness Beverages',
                        'description' => 'A range of health-conscious beverages, including smoothies and detox juices.',
                        'image_url'   => 'health_wellness_beverages_image_url_here',
                    ],
                ],
                'description' => 'Enhance your culinary offerings with our exclusive selection of food and beverages, carefully chosen to meet the high standards of hotels, restaurants, and coffee shops.',
                'image_url'   => 'https://t4.ftcdn.net/jpg/00/98/99/81/240_F_98998141_WeRx0GKxKUFcCv13XOqQ1QS4j8bmgxK3.jpg',
            ],

            'Cleaning Supplies'                            => [
                'products'    => [
                    [
                        'name'        => 'Industrial-Grade Disinfectants',
                        'description' => 'Powerful disinfectants for maintaining high hygiene standards in hospitality settings.',
                        'image_url'   => 'industrial_grade_disinfectants_image_url_here',
                    ],
                    [
                        'name'        => 'Multi-Surface Cleaners',
                        'description' => 'Versatile cleaners effective on various surfaces, ideal for restaurants and hotels.',
                        'image_url'   => 'multi_surface_cleaners_image_url_here',
                    ],
                    [
                        'name'        => 'Floor Cleaning Solutions',
                        'description' => 'Specially formulated solutions for keeping floors pristine in high-traffic areas.',
                        'image_url'   => 'floor_cleaning_solutions_image_url_here',
                    ],
                    [
                        'name'        => 'Glass and Window Cleaners',
                        'description' => 'Streak-free glass cleaners for clear and sparkling windows and mirrors.',
                        'image_url'   => 'glass_window_cleaners_image_url_here',
                    ],
                    [
                        'name'        => 'Restroom Cleaning Supplies',
                        'description' => 'Effective cleaning agents for maintaining spotless and sanitary restrooms.',
                        'image_url'   => 'restroom_cleaning_supplies_image_url_here',
                    ],
                    [
                        'name'        => 'Hand Soaps and Sanitizers',
                        'description' => 'Gentle yet effective hand soaps and sanitizers for guest and staff use.',
                        'image_url'   => 'hand_soaps_sanitizers_image_url_here',
                    ],
                    [
                        'name'        => 'Waste Management Products',
                        'description' => 'Efficient waste management solutions including bins and recycling products.',
                        'image_url'   => 'waste_management_products_image_url_here',
                    ],
                    [
                        'name'        => 'Air Fresheners and Deodorizers',
                        'description' => 'A range of air fresheners and deodorizers to maintain a pleasant atmosphere.',
                        'image_url'   => 'air_fresheners_deodorizers_image_url_here',
                    ],
                    [
                        'name'        => 'Cleaning Tools and Equipment',
                        'description' => 'Essential tools and equipment for efficient and thorough cleaning.',
                        'image_url'   => 'cleaning_tools_equipment_image_url_here',
                    ],
                    [
                        'name'        => 'Laundry Detergents and Fabric Softeners',
                        'description' => 'High-quality detergents and softeners for hotel and restaurant linens.',
                        'image_url'   => 'laundry_detergents_fabric_softeners_image_url_here',
                    ],
                ],
                'description' => 'Explore our range of cleaning supplies, featuring everything needed to uphold cleanliness and hygiene in hotels, restaurants, and coffee shops.',
                'image_url'   => 'https://t4.ftcdn.net/jpg/00/98/99/81/240_F_98998141_WeRx0GKxKUFcCv13XOqQ1QS4j8bmgxK3.jpg',
            ],
            'Maintenance and Repair Services'              => [
                'products'    => [
                    [
                        'name'        => 'HVAC Maintenance Services',
                        'description' => 'Comprehensive HVAC maintenance for optimal climate control in hospitality settings.',
                        'image_url'   => 'hvac_maintenance_services_image_url_here',
                    ],
                    [
                        'name'        => 'Electrical Repair Services',
                        'description' => 'Expert electrical repair services to ensure safe and continuous operations.',
                        'image_url'   => 'electrical_repair_services_image_url_here',
                    ],
                    [
                        'name'        => 'Plumbing Services',
                        'description' => 'Professional plumbing services for efficient water and waste management.',
                        'image_url'   => 'plumbing_services_image_url_here',
                    ],
                    [
                        'name'        => 'Kitchen Equipment Repair',
                        'description' => 'Specialized repair services for all types of commercial kitchen equipment.',
                        'image_url'   => 'kitchen_equipment_repair_image_url_here',
                    ],
                    [
                        'name'        => 'Furniture and Fixture Repair',
                        'description' => 'Repair and refurbishment services for furniture and fixtures in hospitality venues.',
                        'image_url'   => 'furniture_fixture_repair_image_url_here',
                    ],
                    [
                        'name'        => 'Cleaning and Janitorial Services',
                        'description' => 'Professional cleaning and janitorial services to maintain high standards of hygiene.',
                        'image_url'   => 'cleaning_janitorial_services_image_url_here',
                    ],
                    [
                        'name'        => 'Pest Control Services',
                        'description' => 'Effective pest control solutions to ensure a hygienic and pest-free environment.',
                        'image_url'   => 'pest_control_services_image_url_here',
                    ],
                    [
                        'name'        => 'Safety and Security Systems Maintenance',
                        'description' => 'Maintenance services for safety and security systems to ensure guest and staff safety.',
                        'image_url'   => 'safety_security_systems_maintenance_image_url_here',
                    ],
                    [
                        'name'        => 'Painting and Decoration Services',
                        'description' => 'Professional painting and decorating services to keep premises aesthetically pleasing.',
                        'image_url'   => 'painting_decoration_services_image_url_here',
                    ],
                    [
                        'name'        => 'Flooring Repair and Maintenance',
                        'description' => 'Expert services for the repair and maintenance of various types of flooring.',
                        'image_url'   => 'flooring_repair_maintenance_image_url_here',
                    ],
                ],
                'description' => 'Our tailored maintenance and repair services ensure the smooth operation and pristine appearance of hotels, restaurants, and coffee shops, covering everything from essential repairs to aesthetic upkeep.',
                'image_url'   => 'https://t4.ftcdn.net/jpg/00/98/99/81/240_F_98998141_WeRx0GKxKUFcCv13XOqQ1QS4j8bmgxK3.jpg',
            ],
            'Transportation Services'                      => [
                'products'    => [
                    [
                        'name'        => 'Shuttle Services',
                        'description' => 'Convenient shuttle services for guest transportation between hotels, airports, and key locations.',
                        'image_url'   => 'shuttle_services_image_url_here',
                    ],
                    [
                        'name'        => 'Food Delivery Solutions',
                        'description' => 'Efficient food delivery solutions to expand the reach of restaurant services.',
                        'image_url'   => 'food_delivery_solutions_image_url_here',
                    ],
                    [
                        'name'        => 'Event Transportation',
                        'description' => 'Reliable transportation services for events, ensuring timely and comfortable guest travel.',
                        'image_url'   => 'event_transportation_image_url_here',
                    ],
                    [
                        'name'        => 'Valet Parking Services',
                        'description' => 'Professional valet parking services to enhance the guest experience at hospitality venues.',
                        'image_url'   => 'valet_parking_services_image_url_here',
                    ],
                    [
                        'name'        => 'Supply Chain Logistics',
                        'description' => 'Comprehensive logistics solutions for the efficient management of supplies and inventory.',
                        'image_url'   => 'supply_chain_logistics_image_url_here',
                    ],
                    [
                        'name'        => 'Luxury Car Rentals',
                        'description' => 'Premium car rental services offering luxury vehicles for guest use.',
                        'image_url'   => 'luxury_car_rentals_image_url_here',
                    ],
                    [
                        'name'        => 'Tour and Sightseeing Coordination',
                        'description' => 'Organized tours and sightseeing services for hotel guests, offering unique local experiences.',
                        'image_url'   => 'tour_sightseeing_coordination_image_url_here',
                    ],
                    [
                        'name'        => 'Emergency Transportation Services',
                        'description' => 'Prompt and reliable emergency transportation services to ensure safety and quick response.',
                        'image_url'   => 'emergency_transportation_services_image_url_here',
                    ],
                    [
                        'name'        => 'Catering Transport Solutions',
                        'description' => 'Specialized transport solutions for catering needs, ensuring food quality and timeliness.',
                        'image_url'   => 'catering_transport_solutions_image_url_here',
                    ],
                    [
                        'name'        => 'Equipment and Furniture Moving',
                        'description' => 'Efficient moving services for equipment and furniture, ideal for renovation or relocation needs.',
                        'image_url'   => 'equipment_furniture_moving_image_url_here',
                    ],
                ],
                'description' => 'Explore our transportation services designed to cater to the unique needs of hotels, restaurants, and coffee shops, from guest shuttle services to supply chain logistics.',
                'image_url'   => 'https://t4.ftcdn.net/jpg/00/98/99/81/240_F_98998141_WeRx0GKxKUFcCv13XOqQ1QS4j8bmgxK3.jpg',
            ],
            'Interior Design Services'                     => [
                'products'    => [
                    [
                        'name'        => 'Hotel Room Design',
                        'description' => 'Elegant and functional interior design services for hotel rooms, enhancing guest comfort and experience.',
                        'image_url'   => 'hotel_room_design_image_url_here',
                    ],
                    [
                        'name'        => 'Restaurant Theme Design',
                        'description' => 'Creative and thematic design services to create unique and inviting restaurant spaces.',
                        'image_url'   => 'restaurant_theme_design_image_url_here',
                    ],
                    [
                        'name'        => 'Lobby and Reception Area Design',
                        'description' => 'Stylish and welcoming designs for lobbies and reception areas, setting the tone for guests.',
                        'image_url'   => 'lobby_reception_area_design_image_url_here',
                    ],
                    [
                        'name'        => 'Coffee Shop Interior Design',
                        'description' => 'Cozy and trendy interior design solutions for coffee shops, enhancing the customer experience.',
                        'image_url'   => 'coffee_shop_interior_design_image_url_here',
                    ],
                    [
                        'name'        => 'Lighting and Acoustic Design',
                        'description' => 'Specialized lighting and acoustic design services to improve ambiance and functionality.',
                        'image_url'   => 'lighting_acoustic_design_image_url_here',
                    ],
                    [
                        'name'        => 'Outdoor and Patio Design',
                        'description' => 'Innovative design services for outdoor areas and patios, maximizing space utilization.',
                        'image_url'   => 'outdoor_patio_design_image_url_here',
                    ],
                    [
                        'name'        => 'Custom Furniture Design',
                        'description' => 'Bespoke furniture design services tailored to the specific needs of hospitality businesses.',
                        'image_url'   => 'custom_furniture_design_image_url_here',
                    ],
                    [
                        'name'        => 'Art and Decor Selection',
                        'description' => 'Curated art and decor selection services to enhance the aesthetic appeal of hospitality spaces.',
                        'image_url'   => 'art_decor_selection_image_url_here',
                    ],
                    [
                        'name'        => 'Space Planning and Layout',
                        'description' => 'Efficient space planning and layout services to optimize flow and functionality in hospitality venues.',
                        'image_url'   => 'space_planning_layout_image_url_here',
                    ],
                    [
                        'name'        => 'Sustainable Design Solutions',
                        'description' => 'Eco-friendly and sustainable interior design solutions for environmentally conscious hospitality businesses.',
                        'image_url'   => 'sustainable_design_solutions_image_url_here',
                    ],
                ],
                'description' => 'Discover our range of interior design services, offering bespoke solutions to create stylish and functional spaces for hotels, restaurants, and coffee shops.',
                'image_url'   => 'https://t4.ftcdn.net/jpg/00/98/99/81/240_F_98998141_WeRx0GKxKUFcCv13XOqQ1QS4j8bmgxK3.jpg',
            ],
            'Software Services'                            => [
                'products'    => [
                    [
                        'name'        => 'Property Management Systems',
                        'description' => 'Comprehensive property management software solutions for efficient hotel operations.',
                        'image_url'   => 'property_management_systems_image_url_here',
                    ],
                    [
                        'name'        => 'Point of Sale (POS) Software',
                        'description' => 'Advanced POS software for streamlined sales processes in restaurants and coffee shops.',
                        'image_url'   => 'point_of_sale_software_image_url_here',
                    ],
                    [
                        'name'        => 'Booking and Reservation Systems',
                        'description' => 'User-friendly booking and reservation systems to enhance guest experience and management.',
                        'image_url'   => 'booking_reservation_systems_image_url_here',
                    ],
                    [
                        'name'        => 'Customer Relationship Management',
                        'description' => 'CRM software to manage customer interactions and build lasting relationships.',
                        'image_url'   => 'customer_relationship_management_image_url_here',
                    ],
                    [
                        'name'        => 'Inventory Management Software',
                        'description' => 'Efficient inventory management solutions for optimal stock control and order management.',
                        'image_url'   => 'inventory_management_software_image_url_here',
                    ],
                    [
                        'name'        => 'Digital Menu and Ordering Systems',
                        'description' => 'Innovative digital menu and ordering systems for a modern dining experience.',
                        'image_url'   => 'digital_menu_ordering_systems_image_url_here',
                    ],
                    [
                        'name'        => 'Financial Management Software',
                        'description' => 'Software solutions for financial tracking, budgeting, and reporting in the hospitality industry.',
                        'image_url'   => 'financial_management_software_image_url_here',
                    ],
                    [
                        'name'        => 'Marketing and Analytics Tools',
                        'description' => 'Tools to analyze data and drive marketing strategies for hospitality businesses.',
                        'image_url'   => 'marketing_analytics_tools_image_url_here',
                    ],
                    [
                        'name'        => 'Employee Scheduling Software',
                        'description' => 'Solutions for effective employee scheduling and workforce management.',
                        'image_url'   => 'employee_scheduling_software_image_url_here',
                    ],
                    [
                        'name'        => 'Health and Safety Compliance Software',
                        'description' => 'Software to ensure adherence to health and safety regulations in the hospitality industry.',
                        'image_url'   => 'health_safety_compliance_software_image_url_here',
                    ],
                ],
                'description' => 'Explore our specialized software services designed to streamline and enhance the operations of hotels, restaurants, and coffee shops, from guest management to inventory control.',
                'image_url'   => 'https://t4.ftcdn.net/jpg/00/98/99/81/240_F_98998141_WeRx0GKxKUFcCv13XOqQ1QS4j8bmgxK3.jpg',
            ],
            'Event Planning and Catering Services'         => [
                'products'    => [
                    [
                        'name'        => 'Wedding Planning Services',
                        'description' => 'Comprehensive wedding planning services to create memorable celebrations in hospitality venues.',
                        'image_url'   => 'wedding_planning_services_image_url_here',
                    ],
                    [
                        'name'        => 'Corporate Event Management',
                        'description' => 'Professional services for organizing and managing corporate events, including conferences and meetings.',
                        'image_url'   => 'corporate_event_management_image_url_here',
                    ],
                    [
                        'name'        => 'Catering Services',
                        'description' => 'High-quality catering services offering a range of culinary options for events of all sizes.',
                        'image_url'   => 'catering_services_image_url_here',
                    ],
                    [
                        'name'        => 'Audio-Visual Equipment Rental',
                        'description' => 'Rental services for audio-visual equipment to support various events and presentations.',
                        'image_url'   => 'audio_visual_equipment_rental_image_url_here',
                    ],
                    [
                        'name'        => 'Theme Decoration Services',
                        'description' => 'Custom theme decoration services to enhance the ambiance of special events.',
                        'image_url'   => 'theme_decoration_services_image_url_here',
                    ],
                    [
                        'name'        => 'Entertainment Booking',
                        'description' => 'Services for booking entertainment such as bands, DJs, or speakers for events.',
                        'image_url'   => 'entertainment_booking_image_url_here',
                    ],
                    [
                        'name'        => 'Event Staffing Solutions',
                        'description' => 'Provision of trained staff for events, including servers, bartenders, and support staff.',
                        'image_url'   => 'event_staffing_solutions_image_url_here',
                    ],
                    [
                        'name'        => 'Custom Menu Design',
                        'description' => 'Tailored menu design services to create unique culinary experiences for events.',
                        'image_url'   => 'custom_menu_design_image_url_here',
                    ],
                    [
                        'name'        => 'Logistics and Coordination',
                        'description' => 'Comprehensive logistics and coordination services for smooth execution of events.',
                        'image_url'   => 'logistics_coordination_image_url_here',
                    ],
                    [
                        'name'        => 'Photography and Videography Services',
                        'description' => 'Professional photography and videography services to capture moments from events.',
                        'image_url'   => 'photography_videography_services_image_url_here',
                    ],
                ],
                'description' => 'Explore our range of event planning and catering services, designed to provide seamless and memorable experiences for events hosted in hotels, restaurants, and coffee shops.',
                'image_url'   => 'https://t4.ftcdn.net/jpg/00/98/99/81/240_F_98998141_WeRx0GKxKUFcCv13XOqQ1QS4j8bmgxK3.jpg',
            ],
            'Health and Wellness Services'                 => [
                'products'    => [
                    [
                        'name'        => 'Spa and Massage Services',
                        'description' => 'Luxurious spa and massage services to provide guests with relaxation and rejuvenation.',
                        'image_url'   => 'spa_massage_services_image_url_here',
                    ],
                    [
                        'name'        => 'Fitness and Gym Facilities',
                        'description' => 'State-of-the-art fitness and gym facilities tailored for hotels and resorts.',
                        'image_url'   => 'fitness_gym_facilities_image_url_here',
                    ],
                    [
                        'name'        => 'Yoga and Meditation Classes',
                        'description' => 'Professional yoga and meditation classes for enhancing guest wellness and relaxation.',
                        'image_url'   => 'yoga_meditation_classes_image_url_here',
                    ],
                    [
                        'name'        => 'Nutritional Counseling',
                        'description' => 'Expert nutritional counseling services to promote healthy eating habits among guests.',
                        'image_url'   => 'nutritional_counseling_image_url_here',
                    ],
                    [
                        'name'        => 'Wellness Workshops',
                        'description' => 'Engaging wellness workshops covering topics like stress management, holistic health, and more.',
                        'image_url'   => 'wellness_workshops_image_url_here',
                    ],
                    [
                        'name'        => 'Beauty Treatment Services',
                        'description' => 'A range of beauty treatments including facials, manicures, and pedicures for guests.',
                        'image_url'   => 'beauty_treatment_services_image_url_here',
                    ],
                    [
                        'name'        => 'Therapeutic Services',
                        'description' => 'Various therapeutic services such as aromatherapy, hydrotherapy, and other treatments.',
                        'image_url'   => 'therapeutic_services_image_url_here',
                    ],
                    [
                        'name'        => 'Detox and Cleanse Programs',
                        'description' => 'Customized detox and cleanse programs to promote health and wellness.',
                        'image_url'   => 'detox_cleanse_programs_image_url_here',
                    ],
                    [
                        'name'        => 'Personal Training Services',
                        'description' => 'Personalized fitness training services for guests seeking individualized workout plans.',
                        'image_url'   => 'personal_training_services_image_url_here',
                    ],
                    [
                        'name'        => 'Health and Wellness Retreats',
                        'description' => 'Organized retreats focusing on health, wellness, and relaxation in a serene environment.',
                        'image_url'   => 'health_wellness_retreats_image_url_here',
                    ],
                ],
                'description' => 'Discover our comprehensive health and wellness services, designed to offer guests a holistic experience focusing on relaxation, fitness, and overall well-being in hospitality settings.',
                'image_url'   => 'https://t4.ftcdn.net/jpg/00/98/99/81/240_F_98998141_WeRx0GKxKUFcCv13XOqQ1QS4j8bmgxK3.jpg',
            ],
            'Entertainment and Recreation Services'        => [
                'products'    => [
                    [
                        'name'        => 'Live Music and Performance Bookings',
                        'description' => 'Booking services for live music and performances to enhance the ambiance of hospitality venues.',
                        'image_url'   => 'live_music_performance_bookings_image_url_here',
                    ],
                    [
                        'name'        => 'DJ and Audio Services',
                        'description' => 'Professional DJ and audio services for events, parties, and ambient music needs.',
                        'image_url'   => 'dj_audio_services_image_url_here',
                    ],
                    [
                        'name'        => 'Recreational Activities Coordination',
                        'description' => 'Organizing and coordinating recreational activities for guests in hotels and resorts.',
                        'image_url'   => 'recreational_activities_coordination_image_url_here',
                    ],
                    [
                        'name'        => 'Children’s Entertainment Services',
                        'description' => 'Specialized entertainment services for children, including activities and shows in family-friendly venues.',
                        'image_url'   => 'childrens_entertainment_services_image_url_here',
                    ],
                    [
                        'name'        => 'Themed Event Services',
                        'description' => 'Creation and management of themed events, providing unique experiences for guests.',
                        'image_url'   => 'themed_event_services_image_url_here',
                    ],
                    [
                        'name'        => 'Sports and Fitness Events',
                        'description' => 'Organizing sports and fitness events to engage guests in active and healthy entertainment.',
                        'image_url'   => 'sports_fitness_events_image_url_here',
                    ],
                    [
                        'name'        => 'Cultural and Educational Workshops',
                        'description' => 'Workshops and experiences focusing on cultural and educational themes for an enriching guest experience.',
                        'image_url'   => 'cultural_educational_workshops_image_url_here',
                    ],
                    [
                        'name'        => 'Outdoor Adventure Services',
                        'description' => 'Planning and providing outdoor adventure activities such as hiking, biking, or water sports.',
                        'image_url'   => 'outdoor_adventure_services_image_url_here',
                    ],
                    [
                        'name'        => 'Game Room and Arcade Services',
                        'description' => 'Setting up and managing game rooms or arcades for entertainment in hospitality settings.',
                        'image_url'   => 'game_room_arcade_services_image_url_here',
                    ],
                    [
                        'name'        => 'Pool and Beach Activities',
                        'description' => 'Organizing pool and beach activities for fun and engaging guest experiences.',
                        'image_url'   => 'pool_beach_activities_image_url_here',
                    ],
                ],
                'description' => 'Explore our diverse range of entertainment and recreation services, designed to provide enjoyable and engaging experiences for guests in hotels, restaurants, and coffee shops.',
                'image_url'   => 'https://t4.ftcdn.net/jpg/00/98/99/81/240_F_98998141_WeRx0GKxKUFcCv13XOqQ1QS4j8bmgxK3.jpg',
            ],
            'Technology and Connectivity Solutions'        => [
                'products'    => [
                    [
                        'name'        => 'Wi-Fi and Internet Solutions',
                        'description' => 'High-speed Wi-Fi and internet solutions tailored for seamless connectivity in hospitality environments.',
                        'image_url'   => 'wifi_internet_solutions_image_url_here',
                    ],
                    [
                        'name'        => 'Smart Room Technology',
                        'description' => 'Advanced smart room technology for enhancing guest experience with automated controls and features.',
                        'image_url'   => 'smart_room_technology_image_url_here',
                    ],
                    [
                        'name'        => 'Digital Signage and Display Systems',
                        'description' => 'Cutting-edge digital signage and display systems for effective communication and advertisement.',
                        'image_url'   => 'digital_signage_display_systems_image_url_here',
                    ],
                    [
                        'name'        => 'Audio-Visual and Conference Tech',
                        'description' => 'State-of-the-art audio-visual and conference technology for meetings, events, and entertainment.',
                        'image_url'   => 'audio_visual_conference_tech_image_url_here',
                    ],
                    [
                        'name'        => 'Mobile App and Website Development',
                        'description' => 'Custom mobile app and website development services for enhancing digital presence and customer engagement.',
                        'image_url'   => 'mobile_app_website_development_image_url_here',
                    ],
                    [
                        'name'        => 'Security and Surveillance Systems',
                        'description' => 'Advanced security and surveillance systems for ensuring safety and security within hospitality premises.',
                        'image_url'   => 'security_surveillance_systems_image_url_here',
                    ],
                    [
                        'name'        => 'Payment and Transaction Systems',
                        'description' => 'Efficient payment and transaction systems for smooth financial operations in hospitality settings.',
                        'image_url'   => 'payment_transaction_systems_image_url_here',
                    ],
                    [
                        'name'        => 'Energy Management Solutions',
                        'description' => 'Smart energy management solutions for optimizing energy use and reducing costs.',
                        'image_url'   => 'energy_management_solutions_image_url_here',
                    ],
                    [
                        'name'        => 'Guest Service Automation',
                        'description' => 'Automation technologies to streamline guest services and enhance operational efficiency.',
                        'image_url'   => 'guest_service_automation_image_url_here',
                    ],
                    [
                        'name'        => 'Cloud Computing Services',
                        'description' => 'Cloud computing services for data storage, management, and processing needs in the hospitality industry.',
                        'image_url'   => 'cloud_computing_services_image_url_here',
                    ],
                ],
                'description' => 'Discover our range of technology and connectivity solutions, offering the latest in digital and tech advancements to elevate the experience in hotels, restaurants, and coffee shops.',
                'image_url'   => 'https://t4.ftcdn.net/jpg/00/98/99/81/240_F_98998141_WeRx0GKxKUFcCv13XOqQ1QS4j8bmgxK3.jpg',
            ],
            'Staff Training and Development Services'      => [
                'products'    => [
                    [
                        'name'        => 'Customer Service Training',
                        'description' => 'Comprehensive training programs to enhance staff skills in customer service excellence.',
                        'image_url'   => 'customer_service_training_image_url_here',
                    ],
                    [
                        'name'        => 'Culinary Skills Workshops',
                        'description' => 'Specialized workshops to improve culinary skills and techniques for kitchen staff.',
                        'image_url'   => 'culinary_skills_workshops_image_url_here',
                    ],
                    [
                        'name'        => 'Hospitality Management Training',
                        'description' => 'Training courses focused on hospitality management, covering various aspects of hotel and restaurant operations.',
                        'image_url'   => 'hospitality_management_training_image_url_here',
                    ],
                    [
                        'name'        => 'Barista and Bartending Training',
                        'description' => 'Professional training for baristas and bartenders to master beverage preparation and service.',
                        'image_url'   => 'barista_bartending_training_image_url_here',
                    ],
                    [
                        'name'        => 'Housekeeping and Maintenance Training',
                        'description' => 'Training programs for housekeeping and maintenance staff to ensure high standards of cleanliness and upkeep.',
                        'image_url'   => 'housekeeping_maintenance_training_image_url_here',
                    ],
                    [
                        'name'        => 'Health and Safety Compliance Training',
                        'description' => 'Courses on health and safety standards and compliance in the hospitality industry.',
                        'image_url'   => 'health_safety_compliance_training_image_url_here',
                    ],
                    [
                        'name'        => 'Leadership and Team Building',
                        'description' => 'Leadership and team-building training to foster effective management and teamwork.',
                        'image_url'   => 'leadership_team_building_image_url_here',
                    ],
                    [
                        'name'        => 'Technology and Software Training',
                        'description' => 'Training in the latest technology and software used in the hospitality industry.',
                        'image_url'   => 'technology_software_training_image_url_here',
                    ],
                    [
                        'name'        => 'Language and Communication Skills',
                        'description' => 'Language and communication skills training to enhance staff interaction with diverse clientele.',
                        'image_url'   => 'language_communication_skills_image_url_here',
                    ],
                    [
                        'name'        => 'Sustainability and Eco-friendly Practices',
                        'description' => 'Training on sustainable and eco-friendly practices in the hospitality sector.',
                        'image_url'   => 'sustainability_eco_friendly_practices_image_url_here',
                    ],
                ],
                'description' => 'Explore our range of staff training and development services, designed to elevate the skills and professionalism of employees in hotels, restaurants, and coffee shops.',
                'image_url'   => 'https://t4.ftcdn.net/jpg/00/98/99/81/240_F_98998141_WeRx0GKxKUFcCv13XOqQ1QS4j8bmgxK3.jpg',
            ],
            'Branding and Marketing Services'              => [
                'products'    => [
                    [
                        'name'        => 'Brand Development and Strategy',
                        'description' => 'Expert services in brand development and strategic planning to enhance market presence.',
                        'image_url'   => 'brand_development_strategy_image_url_here',
                    ],
                    [
                        'name'        => 'Digital Marketing Solutions',
                        'description' => 'Comprehensive digital marketing solutions, including SEO, social media, and online advertising.',
                        'image_url'   => 'digital_marketing_solutions_image_url_here',
                    ],
                    [
                        'name'        => 'Content Creation and Management',
                        'description' => 'Professional content creation and management services to engage and attract customers.',
                        'image_url'   => 'content_creation_management_image_url_here',
                    ],
                    [
                        'name'        => 'Social Media Marketing and Management',
                        'description' => 'Tailored social media strategies to build brand awareness and customer engagement.',
                        'image_url'   => 'social_media_marketing_management_image_url_here',
                    ],
                    [
                        'name'        => 'Public Relations and Media Outreach',
                        'description' => 'Public relations services to enhance brand reputation and media outreach.',
                        'image_url'   => 'public_relations_media_outreach_image_url_here',
                    ],
                    [
                        'name'        => 'Event Marketing and Promotion',
                        'description' => 'Services for marketing and promoting events to maximize attendance and impact.',
                        'image_url'   => 'event_marketing_promotion_image_url_here',
                    ],
                    [
                        'name'        => 'Graphic Design and Visual Branding',
                        'description' => 'Creative graphic design services for compelling visual branding and marketing materials.',
                        'image_url'   => 'graphic_design_visual_branding_image_url_here',
                    ],
                    [
                        'name'        => 'Website Development and Optimization',
                        'description' => 'Designing and optimizing websites to enhance user experience and online visibility.',
                        'image_url'   => 'website_development_optimization_image_url_here',
                    ],
                    [
                        'name'        => 'Customer Feedback and Reputation Management',
                        'description' => 'Tools and services for managing customer feedback and online reputation.',
                        'image_url'   => 'customer_feedback_reputation_management_image_url_here',
                    ],
                    [
                        'name'        => 'Market Research and Analysis',
                        'description' => 'In-depth market research and analysis to inform strategic marketing decisions.',
                        'image_url'   => 'market_research_analysis_image_url_here',
                    ],
                ],
                'description' => 'Discover our specialized branding and marketing services, designed to elevate the brand identity and market reach of hotels, restaurants, and coffee shops.',
                'image_url'   => 'https://t4.ftcdn.net/jpg/00/98/99/81/240_F_98998141_WeRx0GKxKUFcCv13XOqQ1QS4j8bmgxK3.jpg',
            ],
            'Licensing and Regulatory Compliance Services' => [
                'products'    => [
                    [
                        'name'        => 'Licensing Assistance',
                        'description' => 'Expert assistance in obtaining and managing necessary licenses for hospitality businesses.',
                        'image_url'   => 'licensing_assistance_image_url_here',
                    ],
                    [
                        'name'        => 'Health and Safety Compliance',
                        'description' => 'Services to ensure compliance with health and safety regulations specific to the hospitality industry.',
                        'image_url'   => 'health_safety_compliance_image_url_here',
                    ],
                    [
                        'name'        => 'Food Safety Certification',
                        'description' => 'Guidance and support in obtaining food safety certifications and maintaining standards.',
                        'image_url'   => 'food_safety_certification_image_url_here',
                    ],
                    [
                        'name'        => 'Environmental Regulations Compliance',
                        'description' => 'Assistance with adhering to environmental regulations and sustainable practices.',
                        'image_url'   => 'environmental_regulations_compliance_image_url_here',
                    ],
                    [
                        'name'        => 'Employment Law Consultation',
                        'description' => 'Consultation services regarding employment laws, labor standards, and staff management compliance.',
                        'image_url'   => 'employment_law_consultation_image_url_here',
                    ],
                    [
                        'name'        => 'Accessibility Compliance',
                        'description' => 'Services to ensure that facilities and services are compliant with accessibility regulations.',
                        'image_url'   => 'accessibility_compliance_image_url_here',
                    ],
                    [
                        'name'        => 'Alcohol and Beverage Licensing',
                        'description' => 'Assistance with obtaining and managing liquor licenses and compliance with alcohol service laws.',
                        'image_url'   => 'alcohol_beverage_licensing_image_url_here',
                    ],
                    [
                        'name'        => 'Data Privacy and Security Compliance',
                        'description' => 'Services to ensure compliance with data privacy and security laws relevant to hospitality businesses.',
                        'image_url'   => 'data_privacy_security_compliance_image_url_here',
                    ],
                    [
                        'name'        => 'Fire Safety and Emergency Preparedness',
                        'description' => 'Assistance with fire safety measures and emergency preparedness planning.',
                        'image_url'   => 'fire_safety_emergency_preparedness_image_url_here',
                    ],
                    [
                        'name'        => 'Building Code and Zoning Compliance',
                        'description' => 'Guidance on adhering to local building codes and zoning laws for hospitality properties.',
                        'image_url'   => 'building_code_zoning_compliance_image_url_here',
                    ],
                ],
                'description' => 'Explore our range of licensing and regulatory compliance services, offering expert guidance and support to ensure that hotels, restaurants, and coffee shops operate within legal frameworks.',
                'image_url'   => 'https://t4.ftcdn.net/jpg/00/98/99/81/240_F_98998141_WeRx0GKxKUFcCv13XOqQ1QS4j8bmgxK3.jpg',
            ],
            'Staff Recruitment Services'                   => [
                'products'    => [
                    [
                        'name'        => 'Hospitality Staffing Solutions',
                        'description' => 'Comprehensive staffing solutions to recruit skilled professionals for all hospitality roles.',
                        'image_url'   => 'hospitality_staffing_solutions_image_url_here',
                    ],
                    [
                        'name'        => 'Chef and Culinary Staff Recruitment',
                        'description' => 'Specialized recruitment services for chefs and culinary staff with diverse culinary expertise.',
                        'image_url'   => 'chef_culinary_staff_recruitment_image_url_here',
                    ],
                    [
                        'name'        => 'Front Office and Reception Staffing',
                        'description' => 'Recruitment of experienced front office and reception staff for exceptional guest services.',
                        'image_url'   => 'front_office_reception_staffing_image_url_here',
                    ],
                    [
                        'name'        => 'Housekeeping and Maintenance Personnel',
                        'description' => 'Sourcing of reliable and efficient housekeeping and maintenance personnel for hotels and restaurants.',
                        'image_url'   => 'housekeeping_maintenance_personnel_image_url_here',
                    ],
                    [
                        'name'        => 'Barista and Bartender Recruitment',
                        'description' => 'Tailored recruitment for skilled baristas and bartenders to enhance beverage services.',
                        'image_url'   => 'barista_bartender_recruitment_image_url_here',
                    ],
                    [
                        'name'        => 'Management and Executive Search',
                        'description' => 'Executive search services for finding top management personnel for leadership roles in hospitality.',
                        'image_url'   => 'management_executive_search_image_url_here',
                    ],
                    [
                        'name'        => 'Event and Banquet Staffing',
                        'description' => 'Recruitment of specialized staff for managing and operating events and banquets.',
                        'image_url'   => 'event_banquet_staffing_image_url_here',
                    ],
                    [
                        'name'        => 'Training and Onboarding Services',
                        'description' => 'Services focused on the training and effective onboarding of new hospitality staff.',
                        'image_url'   => 'training_onboarding_services_image_url_here',
                    ],
                    [
                        'name'        => 'Temporary and Seasonal Staffing',
                        'description' => 'Provision of temporary and seasonal staffing solutions to manage fluctuating business demands.',
                        'image_url'   => 'temporary_seasonal_staffing_image_url_here',
                    ],
                    [
                        'name'        => 'Compliance and Background Checks',
                        'description' => 'Ensuring compliance and thorough background checks in the recruitment process for security and reliability.',
                        'image_url'   => 'compliance_background_checks_image_url_here',
                    ],
                ],
                'description' => 'Explore our specialized staff recruitment services, offering expert solutions for sourcing and placing the ideal candidates in various roles within hotels, restaurants, and coffee shops.',
                'image_url'   => 'https://t4.ftcdn.net/jpg/00/98/99/81/240_F_98998141_WeRx0GKxKUFcCv13XOqQ1QS4j8bmgxK3.jpg',
            ],

        ];
    }
}
