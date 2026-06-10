<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SimpsonsDex - Registrar Personaje</title>
    <style>
        :root {
            --amarillo: #ffd521;
            --azul: #1a3a6b;
            --texto: #1f2937;
            --gris: #6b7280;
            --borde: #d1d5db;
            --error: #dc2626;
            --ok: #16a34a;
        }
        * { box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: var(--azul);
            color: var(--texto);
            margin: 0;
            padding: 2rem 1rem;
            line-height: 1.5;
        }
        .card {
            max-width: 520px;
            margin: 0 auto;
            background: #fff;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,.25);
        }
        h1 {
            margin: 0 0 1.5rem;
            font-size: 1.75rem;
            color: var(--azul);
        }
        h1 span { color: var(--amarillo); -webkit-text-stroke: 1px var(--azul); }
        label { display: block; font-weight: 600; margin-bottom: .35rem; }
        input, select {
            width: 100%;
            padding: .6rem .75rem;
            border: 1px solid var(--borde);
            border-radius: 8px;
            font-size: 1rem;
            margin-bottom: 1rem;
        }
        input.is-invalid, select.is-invalid { border-color: var(--error); }
        .error { color: var(--error); font-size: .85rem; margin: -.75rem 0 1rem; }
        button {
            width: 100%;
            background: var(--amarillo);
            color: var(--azul);
            border: none;
            padding: .75rem;
            font-size: 1rem;
            font-weight: 700;
            border-radius: 8px;
            cursor: pointer;
        }
        button:hover { filter: brightness(.95); }
        .alert-success {
            background: #dcfce7;
            color: var(--ok);
            padding: .75rem 1rem;
            border-radius: 8px;
            margin-bottom: 1.25rem;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Simpsons<span>Dex</span> &middot; Nuevo personaje</h1>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('personajes.store') }}" method="POST">
            @csrf

            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre"
                   class="{{ $errors->has('nombre') ? 'is-invalid' : '' }}"
                   value="{{ old('nombre') }}" placeholder="Ej: Homer Simpson">
            @error('nombre') <div class="error">{{ $message }}</div> @enderror

            <label for="tipo">Tipo</label>
            <select id="tipo" name="tipo" class="{{ $errors->has('tipo') ? 'is-invalid' : '' }}">
                <option value="">Selecciona un tipo</option>
                @foreach (['Familiar', 'Amigo', 'Jefe', 'Vecino'] as $t)
                    <option value="{{ $t }}" {{ old('tipo') === $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
            @error('tipo') <div class="error">{{ $message }}</div> @enderror

            <label for="color_pelo">Color de pelo (codigo)</label>
            <input type="number" id="color_pelo" name="color_pelo"
                   class="{{ $errors->has('color_pelo') ? 'is-invalid' : '' }}"
                   value="{{ old('color_pelo') }}" placeholder="Ej: 1">
            @error('color_pelo') <div class="error">{{ $message }}</div> @enderror

            <label for="trabajo">Trabajo</label>
            <input type="text" id="trabajo" name="trabajo"
                   class="{{ $errors->has('trabajo') ? 'is-invalid' : '' }}"
                   value="{{ old('trabajo') }}" placeholder="Ej: Central Nuclear">
            @error('trabajo') <div class="error">{{ $message }}</div> @enderror

            <button type="submit">Guardar personaje</button>
        </form>
    </div>
</body>
</html>
