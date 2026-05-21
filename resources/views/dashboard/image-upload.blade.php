<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Images — {{ $bien->titre }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; display: flex; }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #1a1a2e;
            position: fixed;
            top: 0; left: 0;
        }

        .sidebar-logo {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-logo h2 { color: white; font-size: 20px; font-weight: 700; }
        .sidebar-logo h2 span { color: #c9a84c; }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: #aaa;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s;
        }

        .menu-item:hover {
            background: rgba(201,168,76,0.15);
            color: #c9a84c;
        }

        .main { margin-left: 260px; flex: 1; padding: 30px; }

        .topbar {
            background: white;
            padding: 15px 30px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .topbar h1 { font-size: 20px; color: #1a1a2e; font-weight: 700; }
        .topbar p { color: #888; font-size: 13px; margin-top: 4px; }

        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            overflow: hidden;
            margin-bottom: 25px;
        }

        .card-header {
            padding: 20px 25px;
            border-bottom: 1px solid #f0f0f0;
            background: linear-gradient(135deg, #1a1a2e, #0f3460);
            color: white;
        }

        .card-header h2 { font-size: 16px; font-weight: 700; }

        .card-body { padding: 30px; }

        /* DROPZONE */
        .dropzone {
            border: 3px dashed #c9a84c;
            border-radius: 12px;
            padding: 50px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: #fef9e7;
        }

        .dropzone:hover { background: #fef3cd; }
        .dropzone .icon { font-size: 50px; margin-bottom: 15px; }
        .dropzone h3 { color: #1a1a2e; font-size: 18px; margin-bottom: 8px; }
        .dropzone p { color: #888; font-size: 14px; }

        .dropzone input[type="file"] {
            display: none;
        }

        /* PREVIEW */
        .preview-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .preview-item {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            aspect-ratio: 1;
            background: #f0f0f0;
        }

        .preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .preview-item .remove {
            position: absolute;
            top: 5px;
            right: 5px;
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            cursor: pointer;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* IMAGES EXISTANTES */
        .existing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 15px;
        }

        .existing-item {
            border-radius: 8px;
            overflow: hidden;
            position: relative;
        }

        .existing-item img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }

        .existing-item form {
            position: absolute;
            top: 8px;
            right: 8px;
        }

        .btn-del {
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 5px 10px;
            font-size: 12px;
            cursor: pointer;
        }

        .btn-submit {
            padding: 14px 40px;
            background: #c9a84c;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
            width: 100%;
            transition: opacity 0.3s;
        }

        .btn-submit:hover { opacity: 0.9; }

        .btn-skip {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #888;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-skip:hover { color: #333; }

        .alert-success {
            background: #eafaf1;
            color: #27ae60;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #27ae60;
        }

        .bien-info {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px 20px;
            margin-bottom: 20px;
            display: flex;
            gap: 20px;
        }

        .bien-info div { font-size: 14px; color: #555; }
        .bien-info strong { color: #1a1a2e; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-logo">
        <h2>Immo <span>Prestige</span></h2>
    </div>
    <div style="padding: 20px 0;">
        <a href="/admin/dashboard" class="menu-item">📊 Dashboard</a>
        <a href="/biens/create" class="menu-item">🏠 Ajouter un bien</a>
        <a href="/" class="menu-item">🌐 Voir le site</a>
    </div>
</div>

<div class="main">

    @if(session('success'))
        <div class="alert-success">✅ {{ session('success') }}</div>
    @endif

    <div class="topbar">
        <h1>📸 Upload des Photos</h1>
        <p>Ajoutez des photos pour le bien : <strong>{{ $bien->titre }}</strong></p>
    </div>

    <!-- Infos du bien -->
    <div class="bien-info">
        <div>🏠 <strong>{{ $bien->titre }}</strong></div>
        <div>📍 {{ $bien->adresse }}</div>
        <div>💰 {{ number_format($bien->prix, 0, ',', ' ') }} MAD</div>
        <div>🏷️ {{ ucfirst($bien->categorie) }}</div>
    </div>

    <!-- Images existantes -->
    @if($images->count() > 0)
    <div class="card">
        <div class="card-header">
            <h2>📷 Photos actuelles ({{ $images->count() }})</h2>
        </div>
        <div class="card-body">
            <div class="existing-grid">
                @foreach($images as $img)
                <div class="existing-item">
                    <img src="/{{ $img->chemin }}" alt="Photo bien">
                    <form method="POST" action="/images/{{ $img->idImage }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-del"
                            onclick="return confirm('Supprimer ?')">🗑️</button>
                    </form>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Upload nouvelles images -->
    <div class="card">
        <div class="card-header">
            <h2>➕ Ajouter des Photos</h2>
        </div>
        <div class="card-body">
            <form method="POST"
                  action="/biens/{{ $bien->idBiens }}/images"
                  enctype="multipart/form-data">
                @csrf

                <div class="dropzone" onclick="document.getElementById('fileInput').click()">
                    <div class="icon">📸</div>
                    <h3>Cliquez pour choisir des photos</h3>
                    <p>JPEG, PNG, WebP — Max 5MB par image</p>
                    <input type="file"
                           id="fileInput"
                           name="images[]"
                           multiple
                           accept="image/*"
                           onchange="previewImages(this)">
                </div>

                <div class="preview-grid" id="previewGrid"></div>

                <button type="submit" class="btn-submit">
                    📤 Uploader les photos
                </button>
            </form>

            <a href="/admin/dashboard" class="btn-skip">
                ⏭️ Passer — ajouter les photos plus tard
            </a>
        </div>
    </div>
</div>

<script>
function previewImages(input) {
    const grid = document.getElementById('previewGrid');
    grid.innerHTML = '';

    Array.from(input.files).forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = (e) => {
            const div = document.createElement('div');
            div.className = 'preview-item';
            div.innerHTML = `
                <img src="${e.target.result}" alt="Preview">
                <button class="remove" type="button" onclick="removePreview(${index})">✕</button>
            `;
            grid.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
}

function removePreview(index) {
    const grid = document.getElementById('previewGrid');
    grid.children[index]?.remove();
}
</script>

</body>
</html>