<?php

namespace Tests\Feature;

use App\Models\ApplicationCategory;
use App\Models\InternalApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationCategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_management_requires_admin_login(): void
    {
        $this->get(route('admin.categories.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_authenticated_admin_can_view_category_management_page(): void
    {
        ApplicationCategory::query()->create(['name' => 'Kepegawaian']);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('Manajemen kategori')
            ->assertSee('Kepegawaian');
    }

    public function test_category_creation_and_edit_forms_render(): void
    {
        $category = ApplicationCategory::query()->create(['name' => 'Kepegawaian']);
        $this->actingAs(User::factory()->create());

        $this->get(route('admin.categories.create'))
            ->assertOk()
            ->assertSee('Nama kategori');

        $this->get(route('admin.categories.edit', $category))
            ->assertOk()
            ->assertSee('Kepegawaian');
    }

    public function test_admin_can_create_a_category(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.categories.store'), ['name' => 'Layanan Umum'])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('application_categories', ['name' => 'Layanan Umum']);
    }

    public function test_duplicate_category_name_is_rejected_with_validation_message(): void
    {
        ApplicationCategory::query()->create(['name' => 'Kepegawaian']);

        $this->actingAs(User::factory()->create())
            ->post(route('admin.categories.store'), ['name' => 'Kepegawaian'])
            ->assertSessionHasErrors(['name' => 'The name has already been taken.']);

        $this->assertDatabaseCount('application_categories', 1);
    }

    public function test_renaming_category_updates_applications_and_portal(): void
    {
        $category = ApplicationCategory::query()->create(['name' => 'Kepegawaian']);
        InternalApplication::query()->create([
            'name' => 'SIMPEG',
            'slug' => 'simpeg',
            'description' => 'Aplikasi pegawai',
            'url' => 'https://example.com',
            'category' => $category->name,
        ]);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.categories.update', $category), ['name' => 'Sumber Daya Manusia'])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('application_categories', ['name' => 'Sumber Daya Manusia']);
        $this->assertDatabaseHas('internal_applications', [
            'name' => 'SIMPEG',
            'category' => 'Sumber Daya Manusia',
        ]);

        $this->withSession([
            'portal_access_token' => 'encrypted-token',
            'portal_user' => ['full_name' => 'Portal User', 'job_position' => 'Staf'],
        ])->get(route('portal.index'))->assertSee('Sumber Daya Manusia');
    }

    public function test_admin_cannot_delete_a_category_used_by_an_application(): void
    {
        $category = ApplicationCategory::query()->create(['name' => 'Administrasi']);
        InternalApplication::query()->create([
            'name' => 'E-Arsip',
            'slug' => 'e-arsip',
            'description' => 'Arsip digital',
            'url' => 'https://example.com',
            'category' => $category->name,
        ]);

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.categories.destroy', $category))
            ->assertSessionHasErrors([
                'category' => 'Kategori tidak dapat dihapus karena masih digunakan oleh aplikasi.',
            ]);

        $this->assertDatabaseHas('application_categories', ['id' => $category->id]);
    }

    public function test_admin_can_delete_an_unused_category(): void
    {
        $category = ApplicationCategory::query()->create(['name' => 'Operasional']);

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseMissing('application_categories', ['id' => $category->id]);
    }

    public function test_application_category_must_exist_and_is_available_in_form(): void
    {
        $user = User::factory()->create();
        ApplicationCategory::query()->create(['name' => 'Layanan']);

        $this->actingAs($user)
            ->get(route('admin.applications.create'))
            ->assertOk()
            ->assertSee('<option value="Layanan"', false);

        $this->actingAs($user)
            ->post(route('admin.applications.store'), [
                'name' => 'Portal Baru',
                'description' => 'Deskripsi portal baru',
                'url' => 'https://example.org',
                'category' => 'Kategori Tidak Terdaftar',
                'status' => 'Aktif',
                'color' => '#2563EB',
                'sort_order' => 1,
                'launch_mode' => 'iframe',
            ])
            ->assertSessionHasErrors(['category' => 'The selected category is invalid.']);

        $this->assertDatabaseMissing('internal_applications', ['name' => 'Portal Baru']);
    }
}
