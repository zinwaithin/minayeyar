<?php

namespace Database\Seeders;

use App\Models\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menuCategories = [

            // 01 - RICE
            [
                'id' => 'rice',
                'name' => 'ထမင်းနှင့် တွဲဖက်စားဖွယ်',
                'items' => [
                    ['ထမင်းဖြူ', 'Steamed Rice', 3500, 'ပူပူနွေးနွေး၊ နူးညံ့အိစက်သော ထမင်းဖြူ။ ဟင်းလျာများ၏ အရသာကို ပိုမိုပေါ်လွင်စေပါသည်။'],
                    ['ပဲထမင်း', 'Pea Rice', 5500, 'ပဲ၏ သဘာဝအချိုဓာတ်နှင့် ထမင်း၏ နူးညံ့မှုတို့ ပေါင်းစပ်ထားသော မွှေးကြိုင်သည့် ထမင်း။'],
                    ['အုန်းထမင်း', 'Coconut Rice', 7500, 'အုန်းနို့အနံ့မွှေးမွှေး၊ ချိုဆိမ့်ဆိမ့်အရသာနှင့် နူးညံ့သော ထမင်းလုံးများ။'],
                    ['ထမင်းပေါင်း', 'Steamed Rice with Toppings', 9500, 'ပူနွေးသောထမင်းပေါ်တွင် ဟင်းသီးဟင်းရွက်နှင့် အရသာရှိသော ဟင်းအနှစ်တို့ ပေါင်းစပ်တင်ဆက်ထားပါသည်။'],
                ],
            ],

            // 02 - CHICKEN
            [
                'id' => 'chicken',
                'name' => 'ကြက်သား',
                'items' => [
                    ['ကြက်သားဆီပြန်', 'Burmese Chicken Curry', 17000, 'နူးညံ့သောကြက်သားကို ကြက်သွန်အနှစ်နှင့် ဟင်းခတ်အမွှေးအကြိုင်များဖြင့် ဆီပြန်အောင် ချက်ထားသော အရသာလေးနက်သည့်ဟင်း။'],
                    ['ကြက်သားအာလူးဟင်း', 'Chicken & Potato Curry', 18000, 'နူးအိသောအာလူးနှင့် ကြက်သားတို့တွင် ဟင်းအနှစ်စိမ့်ဝင်ပြီး ချိုဆိမ့်မွှေးကြိုင်သောအရသာ ရရှိစေပါသည်။'],
                    ['ကြက်သားဂျင်းချက်', 'Ginger Chicken', 17000, 'ဂျင်းနံ့သင်းသင်းနှင့် ကြက်သား၏ သဘာဝအချိုအရသာတို့ ပေါင်းစပ်ထားသော ပေါ့ပါးမွှေးကြိုင်သည့်ဟင်း။'],
                    ['ကြက်သားကြွပ်ကြော်', 'Crispy Chicken', 18000, 'ကြွပ်ရွသောအပြင်လွှာနှင့် အတွင်းသားအရည်ရွှမ်းမှုတို့ကြောင့် တစ်ကိုက်ချင်းစီ အရသာပြည့်ဝနေသော ကြက်သားကြော်။'],
                    ['ကြက်သားကင်', 'Grilled Chicken', 19000, 'မီးကင်ရနံ့သင်းသင်း၊ ဟင်းခတ်အမွှေးအကြိုင်စိမ့်ဝင်ထားပြီး အတွင်းသားနူးညံ့သော ကြက်သားကင်။'],
                ],
            ],

            // 03 - PORK
            [
                'id' => 'pork',
                'name' => 'ဝက်သား',
                'items' => [
                    ['ဝက်သားနှပ်', 'Slow-cooked Pork Curry', 19000, 'ဝက်သားကို ဟင်းခတ်အနှစ်များဖြင့် အချိန်ယူနှပ်ချက်ထားသောကြောင့် နူးအိပြီး အရသာစိမ့်ဝင်ပြည့်ဝနေပါသည်။'],
                    ['ဝက်သားကြွပ်ကြော်', 'Crispy Fried Pork', 21000, 'အပြင်သားကြွပ်ရွပြီး အတွင်းသားဆိမ့်သက်သော ဝက်သားကြော်ကို အရသာပြည့်ဝစွာ တင်ဆက်ထားပါသည်။'],
                ],
            ],

            // 04 - GOAT
            [
                'id' => 'goat',
                'name' => 'ဆိတ်သား',
                'items' => [
                    ['ဆိတ်သားနှပ်', 'Goat Curry', 25000, 'နူးညံ့အိစက်သော ဆိတ်သားကို ရိုးရာဟင်းခတ်အမွှေးအကြိုင်များဖြင့် အချိန်ယူနှပ်ချက်ထားပြီး အရသာစိမ့်ဝင်ပြည့်ဝနေပါသည်။'],
                ],
            ],

            // 05 - SEAFOOD
            [
                'id' => 'seafood',
                'name' => 'ငါး / ပင်လယ်စာ',
                'items' => [
                    ['ပုစွန်ဆီပြန်', 'Prawn Curry', 28000, 'ပုစွန်၏ သဘာဝချိုမြိန်မှုနှင့် ကြက်သွန်၊ ငရုတ်သီးအနှစ်တို့ ပေါင်းစပ်ထားသော စပ်မွှေးပြီး အရသာပြည့်ဝသည့်ဟင်း။'],
                    ['ပြည်ကြီးငါးဟင်း', 'Squid Curry', 24000, 'ပြည်ကြီးငါးအသားနူးနူးကို ကြက်သွန်၊ ငရုတ်သီးနှင့် ဟင်းခတ်အနှစ်များဖြင့် ချက်ပြုတ်ထားသော စပ်မွှေးသည့်ဟင်းလျာ။'],
                ],
            ],

            // 06 - DESSERTS & DRINKS
            [
                'id' => 'desserts',
                'name' => 'အချိုပွဲ / သောက်စရာ',
                'items' => [
                    ['မုန့်လက်ဆောင်း', 'Mont Let Saung', 7500, 'နူးညံ့သော မုန့်ဖတ်များကို အုန်းနို့နှင့် ထန်းလျက်ချိုရည်အရသာတို့ဖြင့် အေးမြစွာ တင်ဆက်ထားပါသည်။'],
                    ['သံပရာရည်', 'Fresh Lime Juice', 5500, 'သံပရာ၏ လန်းဆန်းသောအချဉ်ဓာတ်နှင့် ချိုမြိန်မှုမျှတစွာ ပေါင်းစပ်ထားသော အေးမြသည့်ဖျော်ရည်။'],
                ],
            ],

        ];

        $imageFiles = [
            'ထမင်းဖြူ' => 'steamed-rice.webp',
            'ပဲထမင်း' => 'pea-rice.webp',
            'အုန်းထမင်း' => 'coconut-rice.webp',
            'ထမင်းပေါင်း' => 'steamed-rice-with-toppings.webp',
            'ကြက်သားဆီပြန်' => 'chicken-curry.webp',
            'ကြက်သားအာလူးဟင်း' => 'chicken-potato-curry.webp',
            'ကြက်သားဂျင်းချက်' => 'ginger-chicken.webp',
            'ကြက်သားကြွပ်ကြော်' => 'crispy-chicken.webp',
            'ကြက်သားကင်' => 'grilled-chicken.webp',
            'ဝက်သားနှပ်' => 'pork-curry.webp',
            'ဝက်သားကြွပ်ကြော်' => 'crispy-fried-pork.webp',
            'ဆိတ်သားနှပ်' => 'goat-curry.webp',
            'ပုစွန်ဆီပြန်' => 'prawn-curry.webp',
            'ပြည်ကြီးငါးဟင်း' => 'squid-curry.webp',
            'မုန့်လက်ဆောင်း' => 'mont-let-saung.webp',
            'သံပရာရည်' => 'fresh-lime-juice.webp',
        ];

        $signatureDishes = [
            'ဆိတ်သားနှပ်',
            'ပုစွန်ဆီပြန်',
            'ကြက်သားဆီပြန်',
        ];

        foreach ($menuCategories as $categoryIndex => $categoryData) {

            $category = MenuCategory::firstOrCreate(
                ['slug' => $categoryData['id']],
                [
                    'name' => $categoryData['name'],
                    'sort_order' => $categoryIndex + 1,
                ]
            );

            foreach ($categoryData['items'] as $itemIndex => $dish) {

                [$name, $englishName, $price, $description] = $dish;

                $imageFile = $imageFiles[$name]
                    ?? Str::slug($englishName) . '.webp';

                MenuItem::firstOrCreate(
                    ['slug' => Str::slug($englishName)],
                    [
                        'menu_category_id' => $category->id,
                        'name' => $name,
                        'english_name' => $englishName,
                        'description' => $description,
                        'price' => $price,
                        'image_path' => 'assets/images/menu/' . $imageFile,
                        'is_featured' => in_array($name, $signatureDishes, true),
                        'is_active' => true,
                        'sort_order' => $itemIndex + 1,
                    ]
                );
            }
        }
    }
}
