<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    public const NAMES = [
        'Construction & Infrastructure',
        'Furniture & Decor',
        'Kitchen Equipment',
        'Tableware',
        'Bedding & Linens',
        'Electronics & Appliances',
        'Food & Beverages',
        'Cleaning Supplies',
        'Professional Services',
        'Miscellaneous Supplies',
    ];

    public const NAMES_DESCRIPTIONS_MAP = [
        'Construction & Infrastructure Products' => 'Discover suppliers providing state-of-the-art construction and infrastructure products.',
        'Furniture & Decor'             => 'Dive into a world of luxury with suppliers offering chic furniture and decor, ensuring your hotel or restaurant emanates style and comfort.',
        'Kitchen Equipment'             => 'Elevate your culinary game. Find suppliers who deliver top-notch kitchen equipment, ensuring efficiency and perfection for every dish served.',
        'Tableware'                     => 'Impress your guests with elegant tableware. From fine dining to casual settings, find suppliers that cater to all your dining presentation needs.',
        'Bedding & Linens'              => "Guarantee your guests a blissful night's rest. Explore suppliers specializing in luxurious bedding and linens that promise both comfort and durability.",
        'Electronics & Appliances'      => ' Modernize your establishment. Seek suppliers offering the latest in electronics and appliances, designed to provide maximum comfort to your guests.',
        'Food & Beverages'              => "Entice your guests' palates. Connect with suppliers offering a rich array of gourmet foods and beverages, ensuring a memorable dining experience.",
        'Cleaning Supplies'             => ' Maintain impeccable cleanliness standards. Discover suppliers with top-tier cleaning products that ensure a pristine and hygienic environment.',
        'Professional Services'         => 'Elevate your operations. Engage with professional service suppliers who can offer expertise and solutions tailored to the unique demands of the hospitality industry.',
        'Miscellaneous Supplies'        => 'Every detail counts. Find suppliers that cater to those niche needs, ensuring your hotel or restaurant is always well-equipped and ready to serve.',
        'Toiletries Supplies' => 'Toiletries Supplies',
        'Food and Beverage Supplies' => 'For hotels with restaurants or room service, regular supply of food and beverage',


        'Maintenance and Repair Services' => 'Regular maintenance of the building, rooms,plumbing, electrical work, painting, and more.',
        'Transportation Services' => 'Offer pick and drop services for hotel guests',
        'Interior Design Services'             => 'Dive into a world of luxury with suppliers offering chic furniture and decor, ensuring your hotel or restaurant emanates style and comfort.',
        'Construction & Infrastructure Services' => 'Discover suppliers providing state-of-the-art construction and infrastructure solutions, ideal for creating the ultimate guest experience in your establishment.',
        'Software Services' => 'software for managing bookings, customer service, and other digital operations',
    ];

    public const NAMES_IMAGES_MAP = [
        'Construction & Infrastructure' => 'https://t4.ftcdn.net/jpg/04/04/83/61/240_F_404836173_VgIflrb6dSDFxy3GP9srqWm6ZKkTY7iu.jpg',
        'Furniture & Decor'             => 'https://t4.ftcdn.net/jpg/00/98/99/81/240_F_98998141_WeRx0GKxKUFcCv13XOqQ1QS4j8bmgxK3.jpg',
        'Kitchen Equipment'             => 'https://t3.ftcdn.net/jpg/01/00/41/96/240_F_100419619_dewVnel2VXjYdDGaC6FudhS9HTaJcEW6.jpg',
        'Tableware'                     => 'https://t4.ftcdn.net/jpg/02/43/65/25/240_F_243652506_iCoIgtSz7kB50x9NL0e2hz8FHHB0ZWF7.jpg',
        'Bedding & Linens'              => 'https://t3.ftcdn.net/jpg/04/81/79/72/240_F_481797256_tw9CGjQ9xkCycPBEsAc3fNUwEbn7owbA.jpg',
        'Electronics & Appliances'      => 'https://t3.ftcdn.net/jpg/03/17/50/20/240_F_317502047_8tJSuGnxz3eB2xTRG6mStWt4Ckn9xRrv.jpg',
        'Food & Beverages'              => 'https://t3.ftcdn.net/jpg/05/07/69/60/240_F_507696039_DS5apWwP35OKbvJkMIOC6uh50FeHQgf5.jpg',
        'Cleaning Supplies'             => 'https://t3.ftcdn.net/jpg/03/00/72/30/240_F_300723051_uYhVVS6LCa3KrJzLBHBEfppPXXJF9CMu.jpg',
        'Professional Services'         => 'https://t3.ftcdn.net/jpg/01/72/62/74/240_F_172627439_O2gWOxag5lsRtRg0Xn53px8q9RoH5pEK.jpg',
        'Miscellaneous Supplies'        => 'https://t3.ftcdn.net/jpg/01/62/50/42/240_F_162504223_M0WO1IVu54mSSFKHlUiVsmMNXkLPfqRs.jpg',
    ];

    protected $fillable = [
        'name',
        'description',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }
}
