<?php

namespace Tests\Feature;

use App\Models\Tbmenu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenunavTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_for_menunav(): void
    {
        $this->get('/menunav')->assertRedirect('/login');
        $this->get('/menunav/tambah')->assertRedirect('/login');
    }

    public function test_authenticated_user_sees_menu_list_with_parent_name(): void
    {
        $pages = Tbmenu::create(['menu' => 'Pages', 'urutan' => 4, 'link' => '', 'id_induk' => 0, 'target' => '']);
        Tbmenu::create(['menu' => 'Page 1', 'urutan' => 1, 'link' => '', 'id_induk' => $pages->id_menu, 'target' => '']);
        $user = User::factory()->create();

        $this->actingAs($user)->get('/menunav')
            ->assertOk()
            ->assertSee('Menu Navigasi')
            ->assertSee('table table-striped', false)
            ->assertSee('Pages')
            ->assertSee('Page 1')
            ->assertSee('Baru');
    }

    public function test_create_menu_and_child_menu(): void
    {
        $user = User::factory()->create();
        $pages = Tbmenu::create(['menu' => 'Pages', 'urutan' => 4, 'link' => '', 'id_induk' => 0, 'target' => '']);

        $this->actingAs($user)->post('/menunav/tambah_simpan', [
            'menu' => 'My New Menu',
            'link' => 'link',
            'urutan' => 4,
            'id_induk' => 0,
            'target' => '_blank',
        ])->assertRedirect('/menunav');
        $this->assertDatabaseHas('tbmenu', ['menu' => 'My New Menu', 'link' => 'link', 'urutan' => 4, 'id_induk' => 0, 'target' => '_blank']);

        $this->actingAs($user)->post('/menunav/tambah_simpan', [
            'menu' => 'Page 1',
            'link' => '',
            'urutan' => 1,
            'id_induk' => $pages->id_menu,
            'target' => '',
        ])->assertRedirect('/menunav');
        $this->assertDatabaseHas('tbmenu', ['menu' => 'Page 1', 'id_induk' => $pages->id_menu]);
    }

    public function test_create_menu_with_empty_link_stores_empty_string_not_null(): void
    {
        // Regresi untuk error 1048 "Column 'link' cannot be null":
        // kolom link/target di tabel TIDAK boleh NULL, jadi input
        // kosong harus tersimpan sebagai string kosong ''.
        $user = User::factory()->create();

        $this->actingAs($user)->post('/menunav/tambah_simpan', [
            'menu' => 'HomePage3',
            'link' => '',
            'urutan' => 3,
            'id_induk' => 0,
            'target' => '',
        ])->assertRedirect('/menunav');
        $this->assertDatabaseHas('tbmenu', ['menu' => 'HomePage3', 'link' => '', 'urutan' => 3, 'id_induk' => 0, 'target' => '']);
    }

    public function test_tambah_form_renders_add_form_not_edit_form(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/menunav/tambah')
            ->assertOk()
            ->assertSee('Tambah Menu Navigasi')
            ->assertSee('/menunav/tambah_simpan', false)
            ->assertDontSee('Edit Menu Navigasi');
    }

    public function test_edit_form_carries_hidden_id(): void
    {
        $user = User::factory()->create();
        $menu = Tbmenu::create(['menu' => 'Lama', 'urutan' => 1, 'link' => '', 'id_induk' => 0, 'target' => '']);

        $this->actingAs($user)->get('/menunav/edit?id=' . $menu->id_menu)
            ->assertOk()
            ->assertSee('Edit Menu Navigasi')
            ->assertSee('/menunav/edit_simpan', false)
            ->assertSee('name="id" value="' . $menu->id_menu . '"', false);
    }

    public function test_create_menu_requires_menu_name(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/menunav/tambah_simpan', [
            'menu' => '',
            'link' => '',
            'urutan' => 1,
            'id_induk' => 0,
            'target' => '',
        ])->assertSessionHasErrors('menu');
    }

    public function test_edit_menu(): void
    {
        $user = User::factory()->create();
        $menu = Tbmenu::create(['menu' => 'Lama', 'urutan' => 1, 'link' => '', 'id_induk' => 0, 'target' => '']);

        $this->actingAs($user)->get('/menunav/edit?id=' . $menu->id_menu)
            ->assertOk()
            ->assertSee('Lama');

        $this->actingAs($user)->post('/menunav/edit_simpan', [
            'id' => $menu->id_menu,
            'menu' => 'Baru',
            'link' => '/baru',
            'urutan' => 2,
            'id_induk' => 0,
            'target' => '_blank',
        ])->assertRedirect('/menunav');
        $this->assertDatabaseHas('tbmenu', ['id_menu' => $menu->id_menu, 'menu' => 'Baru', 'link' => '/baru', 'urutan' => 2, 'target' => '_blank']);
    }

    public function test_delete_menu_frees_its_children(): void
    {
        $user = User::factory()->create();
        $pages = Tbmenu::create(['menu' => 'Pages', 'urutan' => 4, 'link' => '', 'id_induk' => 0, 'target' => '']);
        $child = Tbmenu::create(['menu' => 'Page 1', 'urutan' => 1, 'link' => '', 'id_induk' => $pages->id_menu, 'target' => '']);

        $this->actingAs($user)->get('/menunav/hapus?id=' . $pages->id_menu)
            ->assertRedirect('/menunav');
        $this->assertDatabaseMissing('tbmenu', ['id_menu' => $pages->id_menu]);
        $this->assertDatabaseHas('tbmenu', ['id_menu' => $child->id_menu, 'id_induk' => 0]);
    }
}
