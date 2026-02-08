<?php
class CSPEngine {
    private $conn;
    private $menuModel;
    
    private $medical_rules = [
        'diabetes' => ['gula_limit' => 3.0], 
        'hipertensi' => ['garam_limit' => 1.0],
        'diet_ketat' => ['kalori_reduction' => 0.8] // 80% of TDEE
    ];

    public function __construct($db) {
        $this->conn = $db;
        include_once 'models/MenuModel.php';
        $this->menuModel = new MenuModel($db);
    }

    /**
     * Main CSP Solver Function
     */
    public function generateRecommendation($userProfile) {
        // 1. Calculate Calorie Needs (Mifflin-St Jeor Equation)
        $bmr = $this->calculateBMR($userProfile);
        $tdee = $this->calculateTDEE($bmr, $userProfile['tingkat_aktivitas']);
        
        // Adjust for medical condition
        if ($userProfile['kondisi_medis'] == 'diet_ketat') {
            $tdee *= 0.85; // Defisit kalori
        }
        
        $target_calories = $tdee;
        $tolerance = 0.15; // 15% tolerance
        
        // 2. Fetch Domains (Menus)
        $breakfast_menus = $this->menuModel->getByCategory('sarapan');
        $lunch_menus = $this->menuModel->getByCategory('makan_siang');
        $dinner_menus = $this->menuModel->getByCategory('makan_malam');
        
        // 3. Apply Unary Constraints (Filter Domains)
        $filtered_breakfast = $this->filterDomain($breakfast_menus, $userProfile);
        $filtered_lunch = $this->filterDomain($lunch_menus, $userProfile);
        $filtered_dinner = $this->filterDomain($dinner_menus, $userProfile);

        // 4. Constraint Propagation & Search (Backtracking-like combination)
        $solutions = [];
        
        foreach ($filtered_breakfast as $b) {
            foreach ($filtered_lunch as $l) {
                // Constraint: Variety (Not same menu - redundant check mainly for ID)
                if ($b['id_menu'] == $l['id_menu']) continue;
                
                foreach ($filtered_dinner as $d) {
                    if ($d['id_menu'] == $l['id_menu'] || $d['id_menu'] == $b['id_menu']) continue;
                    
                    $total_cal = $b['kalori'] + $l['kalori'] + $d['kalori'];
                    
                    // Constraint: Daily Calorie Target
                    if ($total_cal >= ($target_calories * (1 - $tolerance)) && 
                        $total_cal <= ($target_calories * (1 + $tolerance))) {
                        
                        $score = abs($target_calories - $total_cal); // Lower is better
                        $solutions[] = [
                            'score' => $score,
                            'total_calories' => $total_cal,
                            'menu' => [
                                'sarapan' => $b,
                                'makan_siang' => $l,
                                'makan_malam' => $d
                            ]
                        ];
                    }
                }
            }
        }
        
        // 5. Select Best Solution
        usort($solutions, function($a, $b) {
            return $a['score'] <=> $b['score'];
        });
        
        return !empty($solutions) ? $solutions[0] : null;
    }

    private function calculateBMR($p) {
        // Mifflin-St Jeor
        $w = $p['berat_badan'];
        $h = $p['tinggi_badan'];
        
        if (isset($p['umur'])) {
            $a = $p['umur'];
        } else {
            $a = date_diff(date_create($p['tanggal_lahir']), date_create('today'))->y;
        }
        
        if ($p['jenis_kelamin'] == 'L') {
            return (10 * $w) + (6.25 * $h) - (5 * $a) + 5;
        } else {
            return (10 * $w) + (6.25 * $h) - (5 * $a) - 161;
        }
    }

    private function calculateTDEE($bmr, $activity) {
        $factors = [
            'sedentary' => 1.2,
            'ringan' => 1.375,
            'sedang' => 1.55,
            'berat' => 1.725,
            'atlet' => 1.9
        ];
        return $bmr * ($factors[$activity] ?? 1.2);
    }

    private function filterDomain($menus, $profile) {
        $valid = [];
        $user_allergies = array_map('trim', explode(',', strtolower($profile['alergi'] ?? '')));
        $is_diabetic = $profile['kondisi_medis'] == 'diabetes';
        $is_hyper = $profile['kondisi_medis'] == 'hipertensi';
        
        foreach ($menus as $menu) {
            // Constraint: Allergen
            if (!empty($menu['alergen'])) {
                $menu_allergens = array_map('trim', explode(',', strtolower($menu['alergen'])));
                if (!empty(array_intersect($user_allergies, $menu_allergens))) {
                   continue; // Skip this menu
                }
            }
            
            // Constraint: Medical Limits
            if ($is_diabetic && $menu['gula'] > $this->medical_rules['diabetes']['gula_limit']) continue;
            if ($is_hyper && $menu['garam'] > $this->medical_rules['hipertensi']['garam_limit']) continue;
            
            $valid[] = $menu;
        }
        return $valid;
    }
}
?>
