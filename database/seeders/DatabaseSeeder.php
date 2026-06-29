<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\ProductCategory;
use App\Models\Product;
use App\Models\Service;
use App\Models\BlogCategory;
use App\Models\Blog;
use App\Models\Testimonial;
use App\Models\Faq;
use App\Models\ReplacementBrand;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'SRJ Admin',
            'email' => 'admin@srj.co.in',
            'password' => Hash::make('admin123'),
            'is_admin' => true,
        ]);

        // Site Settings
        $settings = [
            'site_name' => 'SRJ Heatt Exchangers India Pvt. Ltd.',
            'phone' => '+(91)-9716115504',
            'phone2' => '01204533028',
            'email' => 'info@srj.co.in',
            'address' => 'A-1114, 11th Floor, I-Thum, A-40, Sector - 62, Noida - 201301',
            'facebook' => 'https://www.facebook.com/srjheattexchangersindia/',
            'instagram' => 'https://www.instagram.com/srj_heatt_exchangers_india/',
            'twitter' => 'https://x.com/SRJ_Heatt_India',
            'youtube' => 'https://www.youtube.com/@SRJHeattExchangersIndia',
            'pinterest' => 'https://in.pinterest.com/SRJ_Heatt_India/',
            'whatsapp' => '919716115504',
            'footer_text' => '© 2026 SRJ Heatt Exchangers India Pvt. Ltd. All Rights Reserved.',
        ];
        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }

        // Sliders
        Slider::create(['title' => 'Welcome to SRJ Heatt Exchangers India Pvt. Ltd.', 'subtitle' => 'Leading Plate Heat Exchanger Manufacturer in India with 17+ years of excellence in engineering precision.', 'image' => 'sliders/default.jpg', 'btn_text' => 'Contact Us', 'btn_link' => '/contact-us', 'order' => 1]);
        Slider::create(['title' => 'Precision Engineering for Industrial Excellence', 'subtitle' => 'We specialize in manufacturing high-quality plate heat exchangers, PHE plates, and gaskets for industrial applications worldwide.', 'image' => 'sliders/default2.jpg', 'btn_text' => 'Our Products', 'btn_link' => '/products', 'order' => 2]);

        // Product Categories
        $cats = [
            ['name' => 'Gasketed Plate Heat Exchangers', 'slug' => 'gasketed-plate-heat-exchangers', 'description' => 'High-efficiency gasketed PHE for industrial heating and cooling applications.', 'icon' => 'fas fa-cogs'],
            ['name' => 'Semi Welded Plate Heat Exchangers', 'slug' => 'semi-welded-plate-heat-exchangers', 'description' => 'Semi-welded design for handling aggressive media and high-pressure applications.', 'icon' => 'fas fa-tools'],
            ['name' => 'Welded Plate Heat Exchangers', 'slug' => 'welded-plate-heat-exchangers', 'description' => 'Fully welded construction for extreme conditions and corrosive fluids.', 'icon' => 'fas fa-industry'],
            ['name' => 'Wide Gap Plate Heat Exchangers', 'slug' => 'wide-gap-plate-heat-exchangers', 'description' => 'Wide gap design for fibrous and particulate-laden fluids.', 'icon' => 'fas fa-expand-arrows-alt'],
            ['name' => 'Brazed Plate Heat Exchangers', 'slug' => 'brazed-plate-heat-exchangers', 'description' => 'Compact brazed construction for HVAC and refrigeration systems.', 'icon' => 'fas fa-fire'],
            ['name' => 'Spiral Heat Exchangers', 'slug' => 'spiral-heat-exchangers', 'description' => 'Spiral design for efficient heat transfer in sludge and wastewater treatment.', 'icon' => 'fas fa-sync-alt'],
        ];
        foreach ($cats as $i => $cat) {
            $cat['order'] = $i + 1;
            $cat['is_active'] = true;
            ProductCategory::create($cat);
        }

        // Products
        $products = [
            ['category_id' => 1, 'name' => 'SRJ GK-100 Gasketed PHE', 'short_description' => 'High-performance gasketed plate heat exchanger for industrial HVAC and process cooling.', 'is_featured' => true],
            ['category_id' => 1, 'name' => 'SRJ GK-200 Gasketed PHE', 'short_description' => 'Medium capacity gasketed plate heat exchanger for dairy and food processing plants.', 'is_featured' => true],
            ['category_id' => 2, 'name' => 'SRJ SW-100 Semi Welded PHE', 'short_description' => 'Semi-welded plate heat exchanger for ammonia refrigeration systems.', 'is_featured' => true],
            ['category_id' => 3, 'name' => 'SRJ WL-100 Welded PHE', 'short_description' => 'Fully welded plate heat exchanger for chemical processing industries.', 'is_featured' => true],
            ['category_id' => 5, 'name' => 'SRJ BR-50 Brazed PHE', 'short_description' => 'Compact brazed plate heat exchanger for HVAC chiller systems.', 'is_featured' => true],
            ['category_id' => 6, 'name' => 'SRJ SP-100 Spiral Heat Exchanger', 'short_description' => 'Spiral heat exchanger for wastewater treatment and sludge handling.', 'is_featured' => true],
        ];
        foreach ($products as $i => $p) {
            $p['slug'] = Str::slug($p['name']);
            $p['is_active'] = true;
            $p['order'] = $i + 1;
            $p['description'] = '<p>' . $p['short_description'] . ' Engineered with precision for maximum thermal efficiency, durability, and easy maintenance. Manufactured at our state-of-the-art facility in Noida, India.</p>';
            $p['specifications'] = ['Material' => 'SS 304/316/Titanium', 'Plate Thickness' => '0.5mm - 1.0mm', 'Max Pressure' => '25 Bar', 'Max Temperature' => '180°C', 'Connection' => 'Flanged'];
            $p['features'] = ['High thermal efficiency', 'Compact design', 'Easy maintenance & cleaning', 'Long service life', 'Corrosion resistant'];
            $p['applications'] = ['HVAC Systems', 'Food & Dairy Processing', 'Chemical Plants', 'Power Generation', 'Pharmaceutical Industry'];
            Product::create($p);
        }

        // Services
        $services = [
            ['title' => 'Plate Heat Exchanger Manufacturing', 'slug' => 'manufacturing', 'short_description' => 'We are trusted plate heat exchanger manufacturers producing industrial PHE plates designed to meet specific process requirements.', 'icon' => 'fas fa-industry'],
            ['title' => 'PHE Replacement Parts & Gaskets', 'slug' => 'replacement-parts', 'short_description' => 'Reliable supply of replacement plates and gaskets compatible with global PHE brands for industrial applications.', 'icon' => 'fas fa-cog'],
            ['title' => 'PHE Cleaning & Maintenance', 'slug' => 'cleaning-maintenance', 'short_description' => 'Professional inspection, cleaning, and repair services to maintain efficiency and performance of industrial PHE.', 'icon' => 'fas fa-wrench'],
            ['title' => 'PHE Installation & Technical Support', 'slug' => 'installation-support', 'short_description' => 'Installation support and technical guidance for proper assembly and leak-free operation of plate heat exchangers.', 'icon' => 'fas fa-headset'],
        ];
        foreach ($services as $i => $s) {
            $s['order'] = $i + 1; $s['is_active'] = true;
            Service::create($s);
        }

        // Blog Categories
        BlogCategory::create(['name' => 'Industry News', 'slug' => 'industry-news', 'is_active' => true]);
        BlogCategory::create(['name' => 'Product Guides', 'slug' => 'product-guides', 'is_active' => true]);
        BlogCategory::create(['name' => 'Technical Articles', 'slug' => 'technical-articles', 'is_active' => true]);

        // Blogs
        Blog::create(['category_id' => 1, 'user_id' => 1, 'title' => 'Plate Heat Exchanger Manufacturers in Sangli: A Practical Buyers Guide', 'slug' => 'plate-heat-exchanger-manufacturers-sangli', 'excerpt' => 'A comprehensive guide for industrial buyers looking for plate heat exchanger manufacturers in Sangli.', 'content' => '<p>When it comes to selecting a plate heat exchanger manufacturer in Sangli, industrial buyers need to consider several key factors including quality certifications, manufacturing capabilities, and after-sales support.</p><p>SRJ Heatt Exchangers India offers a complete range of plate heat exchangers with nationwide delivery and technical support.</p>', 'is_active' => true, 'is_featured' => true, 'published_at' => now()]);
        Blog::create(['category_id' => 2, 'user_id' => 1, 'title' => 'How to Choose the Right PHE for Your Application', 'slug' => 'how-to-choose-right-phe', 'excerpt' => 'Learn the key factors to consider when selecting a plate heat exchanger for your industrial application.', 'content' => '<p>Choosing the right plate heat exchanger requires understanding your process requirements, fluid properties, and operating conditions. This guide covers the essential selection criteria.</p>', 'is_active' => true, 'is_featured' => true, 'published_at' => now()->subDays(3)]);
        Blog::create(['category_id' => 3, 'user_id' => 1, 'title' => 'Understanding PHE Gasket Materials and Their Applications', 'slug' => 'phe-gasket-materials-guide', 'excerpt' => 'A technical overview of different gasket materials used in plate heat exchangers.', 'content' => '<p>PHE gaskets come in various materials including NBR, EPDM, Viton, and more. Each material has specific temperature and chemical resistance properties suitable for different applications.</p>', 'is_active' => true, 'published_at' => now()->subDays(7)]);

        // Testimonials
        $reviews = [
            ['name' => 'Deepak Tyagi', 'company' => 'Tyagi Industries', 'review' => 'Excellent quality plate heat exchangers. The SRJ team provided great technical support and on-time delivery. Highly recommended!', 'rating' => 5],
            ['name' => 'Anil Jain', 'company' => 'Jain Engineering Works', 'review' => 'We have been using SRJ PHE plates and gaskets for our dairy plant. Outstanding performance and competitive pricing.', 'rating' => 5],
            ['name' => 'Basant Kumar', 'company' => 'Kumar Chemicals Pvt Ltd', 'review' => 'Professional team with deep technical knowledge. Their replacement gaskets work perfectly with our existing GEA heat exchangers.', 'rating' => 4],
            ['name' => 'Mansoor Alam', 'company' => 'Alam Process Equipment', 'review' => 'Best plate heat exchanger manufacturer in India. Quality products and excellent after-sales service.', 'rating' => 5],
        ];
        foreach ($reviews as $i => $r) {
            $r['order'] = $i + 1; $r['is_active'] = true;
            Testimonial::create($r);
        }

        // FAQs
        $faqs = [
            ['question' => '1. What is a plate heat exchanger?', 'answer' => 'A plate heat exchanger is an efficient heat transfer system that uses metal plates to transfer heat between fluids. Industrial plate heat exchangers are widely used in HVAC systems, cooling plants, food processing, and plate heat exchanger chiller applications because of their high thermal efficiency and compact design.'],
            ['question' => '2. What is the plate heat exchanger working principle?', 'answer' => 'The plate heat exchanger working principle is based on transferring heat between two fluids through corrugated metal plates. This design increases the heat transfer surface area and improves thermal efficiency while keeping the fluids separated.'],
            ['question' => '3. Which industries use plate heat exchangers?', 'answer' => 'Plate heat exchangers are widely used in HVAC systems, dairy processing, chemical industries, pharmaceutical plants, food processing units, and plate heat exchanger chiller systems where efficient temperature control is required.'],
            ['question' => '4. Are you plate heat exchanger manufacturers in India?', 'answer' => 'Yes, SRJ Heat Exchangers India Pvt. Ltd. is one of the trusted plate heat exchanger manufacturers in India supplying industrial plate heat exchangers, plate heat exchanger PHE plates, and plate heat exchanger gasket components for various industries.'],
            ['question' => '5. Do you supply plate heat exchanger gasket and replacement plates?', 'answer' => 'Yes, we are a reliable plate heat exchanger supplier providing replacement plates and plate heat exchanger gasket solutions compatible with multiple global plate heat exchanger brands used in industrial applications.'],
            ['question' => '6. How can I get plate heat exchanger price and quotation?', 'answer' => 'You can contact our technical team to get the latest plate heat exchanger price and expert guidance for selecting the right plate heat exchangers according to your industry application, capacity, and operating conditions.'],
        ];
        foreach ($faqs as $i => $f) {
            $f['page'] = 'home'; $f['order'] = $i + 1; $f['is_active'] = true;
            Faq::create($f);
        }

        // Replacement Brands
        $brands = [
            'SRJAL', 'APV/SPX', 'Cetetherm', 'CEES', 'Fischer', 'Funke/HRS', 
            'GEA (Kelvion)', 'Hisaka', 'LHE', 'Polaris', 'Reheat', 
            'Schmidt Bretten', 'Sondex/Danfoss', 'Thermowave', 'Thermaline', 
            'Tranter/SWEP', 'VICARB'
        ];
        foreach ($brands as $i => $b) {
            ReplacementBrand::create(['name' => $b, 'slug' => Str::slug($b), 'description' => "$b Replacement Plates & Gaskets.", 'order' => $i + 1, 'is_active' => true]);
        }
    }
}
