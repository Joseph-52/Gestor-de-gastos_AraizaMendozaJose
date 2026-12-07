<?php

namespace Tests\Feature;

use App\Mail\EnviarResumen;
use App\Models\Categoria;
use App\Models\Tag;
use App\Models\Transaccion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TransaccionControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_invitado_no_puede_acceder_a_transacciones(): void
    {
        $response = $this->get('/transacciones');

        $response->assertRedirect('/login');
    }

    public function test_usuario_ve_sus_transacciones_en_index(): void
    {
        $user = User::factory()->create();
        $categoria = Categoria::create(['nombre' => 'Alimentación', 'descripcion' => 'Comidas']);

        Transaccion::create([
            'user_id' => $user->id,
            'categoria_id' => $categoria->id,
            'titulo' => 'Comida corrida',
            'descripcion' => 'Comida en la facultad',
            'monto' => 120.50,
            'fecha' => now()->toDateString(),
            'forma_pago' => 'efectivo',
        ]);

        $response = $this->actingAs($user)->get('/transacciones');

        $response->assertStatus(200);
        $response->assertSee('Comida corrida');
    }

    public function test_post_valido_crea_transaccion_con_tags_e_imagen_y_redirige(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $categoria = Categoria::create(['nombre' => 'Transporte', 'descripcion' => 'Traslados']);
        $tag = Tag::create(['nombre' => 'Urgente']);

        $response = $this->actingAs($user)->post('/transacciones', [
            'titulo' => 'Uber a campus',
            'descripcion' => 'Llegada temprano',
            'monto' => 95.00,
            'fecha' => now()->toDateString(),
            'forma_pago' => 'debito',
            'categoria_id' => $categoria->id,
            'tags' => [$tag->id],
            'imagen' => UploadedFile::fake()->image('recibo.jpg'),
        ]);

        $response->assertRedirect('/transacciones');

        $this->assertDatabaseHas('transaccions', [
            'user_id' => $user->id,
            'categoria_id' => $categoria->id,
            'titulo' => 'Uber a campus',
            'monto' => 95.00,
            'forma_pago' => 'debito',
        ]);

        $transaccion = Transaccion::where('titulo', 'Uber a campus')->firstOrFail();
        $this->assertNotNull($transaccion->imagen_path);
        Storage::disk('public')->assertExists($transaccion->imagen_path);
        $this->assertDatabaseHas('tag_transaccion', [
            'transaccion_id' => $transaccion->id,
            'tag_id' => $tag->id,
        ]);
    }

    public function test_post_invalido_devuelve_errores_de_validacion(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/transacciones', [
            'titulo' => '',
            'monto' => -25,
            'fecha' => 'no-es-fecha',
            'forma_pago' => 'cheque',
            'categoria_id' => 99999,
        ]);

        $response->assertSessionHasErrors([
            'titulo',
            'monto',
            'fecha',
            'forma_pago',
            'categoria_id',
        ]);
    }

    public function test_usuario_no_puede_ver_editar_actualizar_ni_borrar_transaccion_ajena(): void
    {
        $dueno = User::factory()->create();
        $otroUsuario = User::factory()->create();
        $categoria = Categoria::create(['nombre' => 'Salud', 'descripcion' => 'Farmacia']);

        $transaccion = Transaccion::create([
            'user_id' => $dueno->id,
            'categoria_id' => $categoria->id,
            'titulo' => 'Consulta médica',
            'descripcion' => 'Revisión general',
            'monto' => 500.00,
            'fecha' => now()->toDateString(),
            'forma_pago' => 'credito',
        ]);

        $this->actingAs($otroUsuario)->get("/transacciones/{$transaccion->id}")->assertForbidden();
        $this->actingAs($otroUsuario)->get("/transacciones/{$transaccion->id}/edit")->assertForbidden();
        $this->actingAs($otroUsuario)->put("/transacciones/{$transaccion->id}", [
            'titulo' => 'Intento hack',
            'monto' => 10.00,
            'fecha' => now()->toDateString(),
            'forma_pago' => 'efectivo',
            'categoria_id' => $categoria->id,
        ])->assertForbidden();
        $this->actingAs($otroUsuario)->delete("/transacciones/{$transaccion->id}")->assertForbidden();
    }

    public function test_update_actualiza_transaccion_y_redirige(): void
    {
        $user = User::factory()->create();
        $categoria = Categoria::create(['nombre' => 'Hogar', 'descripcion' => 'Casa']);

        $transaccion = Transaccion::create([
            'user_id' => $user->id,
            'categoria_id' => $categoria->id,
            'titulo' => 'Foco LED',
            'descripcion' => 'Sala',
            'monto' => 80.00,
            'fecha' => now()->toDateString(),
            'forma_pago' => 'efectivo',
        ]);

        $response = $this->actingAs($user)->put("/transacciones/{$transaccion->id}", [
            'titulo' => 'Foco LED inteligente',
            'descripcion' => 'Sala principal',
            'monto' => 140.00,
            'fecha' => now()->toDateString(),
            'forma_pago' => 'debito',
            'categoria_id' => $categoria->id,
        ]);

        $response->assertRedirect("/transacciones/{$transaccion->id}");
        $this->assertDatabaseHas('transaccions', [
            'id' => $transaccion->id,
            'titulo' => 'Foco LED inteligente',
            'monto' => 140.00,
        ]);
    }

    public function test_delete_aplica_borrado_logico_y_redirige(): void
    {
        $user = User::factory()->create();
        $categoria = Categoria::create(['nombre' => 'Servicios', 'descripcion' => 'Internet']);

        $transaccion = Transaccion::create([
            'user_id' => $user->id,
            'categoria_id' => $categoria->id,
            'titulo' => 'Internet mensual',
            'descripcion' => 'Fibra óptica',
            'monto' => 450.00,
            'fecha' => now()->toDateString(),
            'forma_pago' => 'debito',
        ]);

        $response = $this->actingAs($user)->delete("/transacciones/{$transaccion->id}");

        $response->assertRedirect('/transacciones');
        $this->assertSoftDeleted('transaccions', ['id' => $transaccion->id]);
    }

    public function test_envia_correo_resumen_mensual(): void
    {
        Mail::fake();

        $user = User::factory()->create();
        $categoria = Categoria::create(['nombre' => 'Alimentación', 'descripcion' => 'Comidas']);

        Transaccion::create([
            'user_id' => $user->id,
            'categoria_id' => $categoria->id,
            'titulo' => 'Tacos',
            'descripcion' => 'Cena',
            'monto' => 75.00,
            'fecha' => now()->toDateString(),
            'forma_pago' => 'efectivo',
        ]);

        $response = $this->actingAs($user)->post('/transacciones/email-resumen');

        $response->assertStatus(302);
        Mail::assertSent(EnviarResumen::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email);
        });
    }
    public function test_vista_create(): void
    {
        $user = User::factory()->create();
        $categoria = Categoria::create(['nombre' => 'Alimentación', 'descripcion' => 'Comidas']);
        $tag = Tag::create(['nombre' => 'Semanal']);

        $response = $this->actingAs($user)->get('/transacciones/create');

        $response->assertStatus(200);
        $response->assertSee('Alimentación');
        $response->assertSee('Semanal');
        $response->assertSee('forma_pago', false);
        $response->assertSee('imagen', false);
    }

    public function test_vista_edit(): void
    {
        $user = User::factory()->create();
        $categoria = Categoria::create(['nombre' => 'Transporte', 'descripcion' => 'Traslados']);

        $transaccion = Transaccion::create([
            'user_id' => $user->id,
            'categoria_id' => $categoria->id,
            'titulo' => 'Camión escolar',
            'descripcion' => 'Ruta diaria',
            'monto' => 45.00,
            'fecha' => now()->toDateString(),
            'forma_pago' => 'efectivo',
        ]);

        $response = $this->actingAs($user)->get("/transacciones/{$transaccion->id}/edit");

        $response->assertStatus(200);
        $response->assertSee('Camión escolar');
        $response->assertSee('Ruta diaria');
        $response->assertSee('45.00');
    }

    public function test_vista_show(): void
    {
        $user = User::factory()->create();
        $categoria = Categoria::create(['nombre' => 'Salud', 'descripcion' => 'Médico']);

        $transaccion = Transaccion::create([
            'user_id' => $user->id,
            'categoria_id' => $categoria->id,
            'titulo' => 'Consulta general',
            'descripcion' => 'Chequeo mensual',
            'monto' => 300.00,
            'fecha' => now()->toDateString(),
            'forma_pago' => 'debito',
            'imagen_path' => 'comprobantes/recibo-prueba.jpg',
        ]);

        $response = $this->actingAs($user)->get("/transacciones/{$transaccion->id}");

        $response->assertStatus(200);
        $response->assertSee('Consulta general');
        $response->assertSee('Chequeo mensual');
        $response->assertSee('Salud');
        $response->assertSee('comprobantes/recibo-prueba.jpg');
    }
}
