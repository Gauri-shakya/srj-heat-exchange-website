<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Faq;
use App\Models\ReplacementBrand;
use Illuminate\Support\Str;

class UpdateDataSeeder extends Seeder
{
    public function run(): void
    {
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Faq::truncate();
        ReplacementBrand::truncate();
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');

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
