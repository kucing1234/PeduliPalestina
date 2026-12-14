@extends('layouts.app')

@section('judul', 'API Integration Demo')

@section('konten')
<section class="api-demo">
  <h2>Frontend &amp; Laravel REST API</h2>
  <p>Halaman ini menggunakan <code>fetch()</code>, JWT Bearer token, dan endpoint <code>/api/programs</code>.</p>

  <div class="demo-grid">
    <form id="login-form" class="card-demo">
      <h3>1. Login JWT</h3>
      <label>Email</label><input id="email" type="email" required>
      <label>Password</label><input id="password" type="password" required>
      <button type="submit">Login</button>
      <pre id="login-result" class="demo-output">Belum login.</pre>
    </form>

    <form id="program-form" class="card-demo" enctype="multipart/form-data">
      <h3>2. Create / Update Program</h3>
      <input type="hidden" id="program-id">
      <label>Nama</label><input id="nama" required maxlength="100">
      <label>Deskripsi</label><textarea id="deskripsi" required></textarea>
      <label>Kategori</label><input id="kategori" value="Umum">
      <label>Gambar</label><input id="image" type="file" accept="image/jpeg,image/png,image/webp">
      <button type="submit">Simpan ke API</button>
      <button type="button" id="reset-form">Reset</button>
    </form>

    <div class="card-demo">
      <h3>3. GET /api/programs</h3>
      <button id="load-programs" type="button">Muat data</button>
      <div id="program-list" class="program-list"></div>
    </div>
  </div>

  <pre id="api-output" class="demo-output">Status API akan ditampilkan di sini.</pre>
</section>

<style>
.api-demo{max-width:1100px;margin:0 auto}.demo-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}
.card-demo{border:1px solid #dbe5f5;border-radius:12px;padding:16px;background:#fff}.card-demo label{display:block;margin-top:8px;font-weight:700}
.card-demo input,.card-demo textarea{width:100%;box-sizing:border-box;margin-top:4px;padding:9px}.card-demo button{margin-top:10px;margin-right:6px}
.demo-output{background:#101b35;color:#eef4ff;padding:12px;border-radius:8px;white-space:pre-wrap;overflow:auto}
.program-list{display:flex;flex-direction:column;gap:8px;margin-top:10px}.program-item{border:1px solid #dde6f4;border-radius:8px;padding:8px}
.program-item img{width:100%;height:120px;object-fit:cover;border-radius:6px}.program-actions{display:flex;gap:6px;margin-top:8px}
@media(max-width:900px){.demo-grid{grid-template-columns:1fr}}
</style>

<script>
let token = sessionStorage.getItem('api-token') || '';
function authHeaders(extra = {}) { return token ? { ...extra, Authorization: `Bearer ${token}` } : extra; }
function showOutput(target, value) {
  document.getElementById(target).textContent = typeof value === 'string' ? value : JSON.stringify(value, null, 2);
}

document.getElementById('login-form').addEventListener('submit', async (event) => {
  event.preventDefault();
  try {
    const response = await fetch('/api/login', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
      body: JSON.stringify({
        email: document.getElementById('email').value,
        password: document.getElementById('password').value,
      }),
    });
    const data = await response.json();
    if (response.ok) {
      token = data.access_token;
      sessionStorage.setItem('api-token', token);
    }
    showOutput('login-result', data);
  } catch (error) {
    showOutput('login-result', { error: error.message });
  }
});

async function loadPrograms() {
  try {
    const response = await fetch('/api/programs', { headers: authHeaders({ Accept: 'application/json' }) });
    const data = await response.json();
    showOutput('api-output', data);
    const list = document.getElementById('program-list');
    list.innerHTML = '';
    (data.data || []).forEach((program) => {
      const item = document.createElement('article');
      item.className = 'program-item';
      if (program.image_url) {
        const image = document.createElement('img');
        image.src = program.image_url;
        image.alt = program.nama;
        item.appendChild(image);
      }

      const name = document.createElement('strong');
      name.textContent = program.nama;
      item.appendChild(name);

      const description = document.createElement('p');
      description.textContent = program.deskripsi;
      item.appendChild(description);

      const actions = document.createElement('div');
      actions.className = 'program-actions';
      actions.innerHTML = `<button type="button" data-edit="${Number(program.id)}">Edit</button>
        <button type="button" data-delete="${Number(program.id)}">Hapus</button>`;
      item.appendChild(actions);
      list.appendChild(item);
    });
  } catch (error) {
    showOutput('api-output', { error: error.message });
  }
}

document.getElementById('load-programs').addEventListener('click', loadPrograms);

document.getElementById('program-list').addEventListener('click', async (event) => {
  const editId = event.target.dataset.edit;
  const deleteId = event.target.dataset.delete;

  if (editId) {
    const response = await fetch(`/api/programs/${editId}`, { headers: authHeaders({ Accept: 'application/json' }) });
    const { data } = await response.json();
    document.getElementById('program-id').value = data.id;
    document.getElementById('nama').value = data.nama;
    document.getElementById('deskripsi').value = data.deskripsi;
    document.getElementById('kategori').value = data.kategori || 'Umum';
  }

  if (deleteId) {
    const response = await fetch(`/api/programs/${deleteId}`, {
      method: 'DELETE',
      headers: authHeaders({ Accept: 'application/json' }),
    });
    showOutput('api-output', await response.json());
    await loadPrograms();
  }
});

document.getElementById('reset-form').addEventListener('click', () => {
  document.getElementById('program-id').value = '';
  document.getElementById('program-form').reset();
});

document.getElementById('program-form').addEventListener('submit', async (event) => {
  event.preventDefault();
  const id = document.getElementById('program-id').value;
  const formData = new FormData();
  formData.append('nama', document.getElementById('nama').value);
  formData.append('deskripsi', document.getElementById('deskripsi').value);
  formData.append('kategori', document.getElementById('kategori').value);
  if (id) formData.append('_method', 'PUT');
  const file = document.getElementById('image').files[0];
  if (file) formData.append('image', file);

  try {
    const response = await fetch(id ? `/api/programs/${id}` : '/api/programs', {
      method: 'POST',
      headers: authHeaders({ Accept: 'application/json' }),
      body: formData,
    });
    showOutput('api-output', await response.json());
    await loadPrograms();
  } catch (error) {
    showOutput('api-output', { error: error.message });
  }
});

loadPrograms();
</script>
@endsection
