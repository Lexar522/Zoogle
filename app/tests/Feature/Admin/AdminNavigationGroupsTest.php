<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Filament\Facades\Filament;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminNavigationGroupsTest extends TestCase
{
    use RefreshDatabase;

    public function test_sidebar_groups_related_sections_together_in_order(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $admin = User::query()->where('email', 'admin@sitezoo.local')->firstOrFail();

        $this->actingAs($admin)->get('/admin')->assertSuccessful();
        Filament::setCurrentPanel('admin');

        $groups = collect(Filament::getNavigation())
            ->filter(fn (NavigationGroup $group): bool => filled($group->getLabel()))
            ->mapWithKeys(fn (NavigationGroup $group): array => [
                $group->getLabel() => collect($group->getItems())
                    ->map(fn (NavigationItem $item): string => $item->getLabel())
                    ->values()
                    ->all(),
            ])
            ->all();

        $this->assertSame([
            'Продажі' => ['Замовлення', 'Акції'],
            'Каталог' => ['Товари', 'Комплекти', 'Категорії', 'Групи опцій'],
            'Відгуки і питання' => ['Відгуки', 'Питання покупців'],
            'Вигляд сайту' => [
                'Головна: хіти та рекомендовані',
                'Чому обирають нас',
                'Шапка каталогу',
                'Сітка каталогу',
                'Сторінки каталогу',
                'Мобільне меню',
                'Футер магазину',
            ],
            'Контент і просування' => ['Статті', 'Маркетинг і соцмережі', 'Google і посилання'],
            'Віртуальна опіка' => ['Тварини під опікою', 'Опікуни', 'Налаштування опіки', 'Благодійність'],
            'Система' => ['Інтеграції', 'Оптимізація зображень', 'Користувачі'],
        ], $groups);
    }
}
