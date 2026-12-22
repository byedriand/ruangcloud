{{-- Panel Pengguna --}}
@php
    $avatarTone = [
        'mint'     => 'bg-gradient-to-br from-[#c9f5e6] to-[#8fe3c5] text-[#087d62] shadow-[inset_0_1px_0_rgba(255,255,255,0.7)]',
        'lavender' => 'bg-gradient-to-br from-[#e2dbff] to-[#bdb0f5] text-[#5a4bb0] shadow-[inset_0_1px_0_rgba(255,255,255,0.7)]',
        'amber'    => 'bg-gradient-to-br from-[#ffe9c2] to-[#ffd08a] text-[#9a5f10] shadow-[inset_0_1px_0_rgba(255,255,255,0.7)]',
        'blue'     => 'bg-gradient-to-br from-[#d6e6ff] to-[#a8c8f5] text-[#35619f] shadow-[inset_0_1px_0_rgba(255,255,255,0.7)]',
    ];
    $tones = ['mint', 'lavender', 'amber', 'blue'];
@endphp

<x-admin-hero eyebrow="Admin Console" title="Manajemen Pengguna" subtitle="Kelola akun, peran administrator, dan batas kuota penyimpanan.">
    <div class="relative">
      <x-icon name="search" class="absolute left-3.5 top-1/2 h-4.5 w-4.5 -translate-y-1/2 text-slate-400" />
      <input id="user-search" class="h-10 w-64 rounded-xl border border-white/30 bg-white/90 pl-10 pr-3.5 text-xs font-medium text-slate-900 outline-none backdrop-blur-md placeholder:text-slate-500 focus:border-emerald-300 focus:ring-4 focus:ring-emerald-300/30"
             placeholder="Cari pengguna..." oninput="filterUsers(this.value)">
    </div>
    <button type="button" onclick="openAddAdmin()"
            class="flex h-10 items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 px-4 text-xs font-bold text-white shadow-md shadow-emerald-600/25 transition-all hover:from-emerald-400 hover:to-teal-400">
      <x-icon name="plus" class="h-4 w-4" /> Tambah Admin
    </button>
</x-admin-hero>

{{-- Stats Mini --}}
<div class="mb-6 grid grid-cols-3 gap-4">
  <div class="rounded-2xl glass-card stat-lift p-5 shadow-sm">
    <div class="flex items-center gap-3"><div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 text-white shadow-lg shadow-emerald-500/30"><x-icon name="users" class="h-5 w-5" /></div><p class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Pengguna</p></div>
    <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ $allUsers->count() }}</p>
    <p class="mt-1 text-xs text-slate-500">+{{ $newUsersThisMonth }} bulan ini</p>
  </div>
  <div class="rounded-2xl glass-card stat-lift p-5 shadow-sm">
    <div class="flex items-center gap-3"><div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-teal-400 to-cyan-500 text-white shadow-lg shadow-teal-500/30"><x-icon name="check" class="h-5 w-5" /></div><p class="text-xs font-bold uppercase tracking-wider text-slate-500">Pengguna Aktif</p></div>
    <p class="mt-2 text-3xl font-extrabold tracking-tight text-emerald-600">{{ $allUsers->where('is_active', true)->count() }}</p>
    <p class="mt-1 text-xs text-slate-500">{{ $allUsers->where('is_active', false)->count() }} nonaktif</p>
  </div>
  <div class="rounded-2xl glass-card stat-lift p-5 shadow-sm">
    <div class="flex items-center gap-3"><div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-violet-400 to-purple-500 text-white shadow-lg shadow-violet-500/30"><x-icon name="lock" class="h-5 w-5" /></div><p class="text-xs font-bold uppercase tracking-wider text-slate-500">Administrator</p></div>
    <p class="mt-2 text-3xl font-extrabold tracking-tight text-purple-600">{{ $allUsers->where('role', 'admin')->count() }}</p>
    <p class="mt-1 text-xs text-slate-500">{{ $allUsers->where('role', 'user')->count() }} pengguna biasa</p>
  </div>
</div>

{{-- Table --}}
<article class="overflow-hidden rounded-3xl glass-card shadow-sm">
  <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4.5">
    <div>
      <h3 class="text-base font-extrabold text-slate-900">Daftar Pengguna</h3>
      <p class="mt-0.5 text-xs text-slate-500">{{ $allUsers->count() }} akun terdaftar</p>
    </div>
    <div class="flex items-center gap-2 text-xs">
      <span class="text-slate-400">Filter:</span>
      <button onclick="filterRole('all')" class="user-filter-btn active rounded-lg px-3 py-1.5 font-bold border border-slate-200 bg-slate-50" data-role="all">Semua</button>
      <button onclick="filterRole('admin')" class="user-filter-btn rounded-lg px-3 py-1.5 font-bold border border-transparent text-slate-500 hover:border-slate-200" data-role="admin">Admin</button>
      <button onclick="filterRole('user')" class="user-filter-btn rounded-lg px-3 py-1.5 font-bold border border-transparent text-slate-500 hover:border-slate-200" data-role="user">Pengguna</button>
    </div>
  </div>

  <div class="overflow-x-auto">
    <table class="w-full min-w-[750px]" id="users-table">
      <thead>
        <tr class="text-xs font-bold uppercase tracking-wider text-slate-500 bg-gradient-to-r from-emerald-100/50 via-white/30 to-teal-100/40 border-b border-white/50">
          <th class="px-6 py-3.5 text-left">Pengguna</th>
          <th class="px-6 py-3.5 text-left">Peran</th>
          <th class="px-6 py-3.5 text-left">Kuota Terpakai</th>
          <th class="px-6 py-3.5 text-left">Status</th>
          <th class="px-6 py-3.5 text-left">Bergabung</th>
          <th class="px-6 py-3.5 text-left"></th>
        </tr>
      </thead>
      <tbody>
        @foreach ($allUsers as $i => $user)
          @php
            $tone = $tones[$i % 4];
            $initials = \App\Support\Fmt::initials($user->name);
            $used = (int) \App\Models\StoredFile::withTrashed()->where('user_id', $user->id)->sum('size');
            $percent = $user->quota_bytes > 0 ? (int) min(100, round($used / $user->quota_bytes * 100)) : 0;
          @endphp
          <tr class="user-row border-t border-slate-100 hover:bg-emerald-50/60 transition-colors" data-name="{{ strtolower($user->name) }}" data-email="{{ strtolower($user->email) }}" data-role="{{ $user->role }}">
            <td class="px-6 py-3.5">
              <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl text-xs font-extrabold {{ $avatarTone[$tone] }}">{{ $initials }}</div>
                <div>
                  <p class="text-sm font-bold text-slate-900">{{ $user->name }}</p>
                  <p class="mt-0.5 text-xs text-slate-500">{{ $user->email }}</p>
                </div>
              </div>
            </td>
            <td class="px-6 py-3.5">
              <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $user->role === 'admin' ? 'bg-purple-50 text-purple-700' : 'bg-slate-100 text-slate-600' }}">
                {{ ucfirst($user->role) }}
              </span>
            </td>
            <td class="px-6 py-3.5 w-52">
              <div class="flex justify-between text-xs mb-1 font-medium text-slate-600">
                <span>{{ \App\Support\Fmt::bytes($used) }}</span>
                <span class="text-slate-400">{{ \App\Support\Fmt::bytes($user->quota_bytes) }}</span>
              </div>
              <div class="h-2 w-36 rounded-full bg-slate-100">
                <div class="h-full rounded-full {{ $percent > 75 ? 'bg-gradient-to-r from-amber-500 to-orange-400' : 'bg-gradient-to-r from-emerald-500 to-teal-400' }}" style="width: {{ max(4, $percent) }}%"></div>
              </div>
            </td>
            <td class="px-6 py-3.5">
              <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $user->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
              </span>
            </td>
            <td class="px-6 py-3.5 text-xs text-slate-500">
              {{ $user->created_at->locale('id')->translatedFormat('j M Y') }}
            </td>
            <td class="px-6 py-3.5 relative">
              <div class="menu relative inline-block">
                <button type="button" data-admin-menu-btn aria-label="Menu pengguna" class="cursor-pointer rounded-xl p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
                  <x-icon name="more" class="h-4.5 w-4.5" />
                </button>
                <div data-admin-menu-panel hidden class="fixed z-50 w-48 rounded-2xl glass-card p-1.5 text-left text-xs font-semibold text-slate-700 shadow-xl shadow-slate-900/10">
                  <button type="button" onclick="updateAdminUser({{ $user->id }}, 'toggle_active')" 
                          class="flex w-full items-center gap-2.5 rounded-xl px-3.5 py-2.5 text-left hover:bg-slate-50"
                          {{ $user->id === auth()->id() ? 'disabled opacity-50' : '' }}>
                    <x-icon name="lock" class="h-4 w-4 text-slate-500" /> 
                    {{ $user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
                  </button>
                  <button type="button" onclick="resetAdminUserPassword({{ $user->id }}, @js($user->name))"
                          class="flex w-full items-center gap-2.5 rounded-xl px-3.5 py-2.5 text-left hover:bg-slate-50"
                          {{ $user->id === auth()->id() ? 'disabled opacity-50' : '' }}>
                    <x-icon name="key" class="h-4 w-4 text-slate-500" />
                    Atur Ulang Kata Sandi
                  </button>
                  <button type="button" onclick="deleteAdminUser({{ $user->id }})" 
                          class="flex w-full items-center gap-2.5 rounded-xl px-3.5 py-2.5 text-left text-rose-600 hover:bg-rose-50" 
                          {{ $user->id === auth()->id() ? 'disabled opacity-50' : '' }}>
                    <x-icon name="trash" class="h-4 w-4 text-rose-500" /> 
                    Hapus Akun
                  </button>
                </div>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</article>

{{-- Modal Tambah Admin --}}
<div id="add-admin-modal" hidden class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-[2px] p-4">
  <div class="w-full max-w-[420px] rounded-[22px] bg-white/70 backdrop-blur-md p-6 shadow-[0_30px_80px_rgba(12,39,31,.20)]">
    <div class="mb-5 flex items-start justify-between">
      <div>
        <h2 class="text-xl font-extrabold tracking-[-0.03em] text-[#1a2320]">Tambah Admin Baru</h2>
        <p class="mt-1 text-sm text-[#64748b]">Buat akun dengan hak akses administrator.</p>
      </div>
      <button type="button" onclick="closeAddAdmin()" class="rounded-xl p-2 text-[#7d8985] hover:bg-[#f2f6f4]">
        <x-icon name="x" class="h-5 w-5" />
      </button>
    </div>

    <form id="add-admin-form" onsubmit="submitAddAdmin(event)" class="space-y-4">
      @csrf
      <label class="block">
        <span class="mb-1.5 block text-xs font-bold text-[#334155]">Nama lengkap</span>
        <input id="aa-name" name="name" type="text" autocomplete="off" placeholder="cth. Budi Santoso"
               class="h-11 w-full rounded-xl border border-[#dbe5e1] bg-white/70 backdrop-blur-md px-4 text-sm outline-none transition focus:border-[#0cb48c] focus:ring-2 focus:ring-[#0cb48c]/10">
        <p id="aa-name-err" class="mt-1.5 hidden text-xs font-medium text-red-500"></p>
      </label>

      <label class="block">
        <span class="mb-1.5 block text-xs font-bold text-[#334155]">Alamat email</span>
        <input id="aa-email" name="email" type="email" autocomplete="off" placeholder="admin@contoh.com"
               class="h-11 w-full rounded-xl border border-[#dbe5e1] bg-white/70 backdrop-blur-md px-4 text-sm outline-none transition focus:border-[#0cb48c] focus:ring-2 focus:ring-[#0cb48c]/10">
        <p id="aa-email-err" class="mt-1.5 hidden text-xs font-medium text-red-500"></p>
      </label>

      <label class="block">
        <span class="mb-1.5 block text-xs font-bold text-[#334155]">Kata sandi</span>
        <div class="relative">
          <input id="aa-password" name="password" type="password" placeholder="Min. 8 karakter"
                 class="h-11 w-full rounded-xl border border-[#dbe5e1] bg-white/70 backdrop-blur-md px-4 pr-16 text-sm outline-none transition focus:border-[#0cb48c] focus:ring-2 focus:ring-[#0cb48c]/10">
          <button type="button" onclick="toggleAaPass('aa-password', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-[#0aa982]">Lihat</button>
        </div>
        <p id="aa-password-err" class="mt-1.5 hidden text-xs font-medium text-red-500"></p>
      </label>

      <label class="block">
        <span class="mb-1.5 block text-xs font-bold text-[#334155]">Konfirmasi kata sandi</span>
        <div class="relative">
          <input id="aa-password-confirmation" name="password_confirmation" type="password" placeholder="Ulangi kata sandi"
                 class="h-11 w-full rounded-xl border border-[#dbe5e1] bg-white/70 backdrop-blur-md px-4 pr-16 text-sm outline-none transition focus:border-[#0cb48c] focus:ring-2 focus:ring-[#0cb48c]/10">
          <button type="button" onclick="toggleAaPass('aa-password-confirmation', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-[#0aa982]">Lihat</button>
        </div>
        <p id="aa-confirm-err" class="mt-1.5 hidden text-xs font-medium text-red-500"></p>
      </label>

      <div class="flex gap-2 pt-1">
        <button type="button" onclick="closeAddAdmin()" class="h-11 flex-1 rounded-xl border border-[#dce5e1] text-sm font-bold text-[#44514d] hover:bg-[#f5f8f7]">Batal</button>
        <button id="aa-submit" type="submit" class="flex h-11 flex-1 items-center justify-center gap-2 rounded-xl bg-[#0cb48c] text-sm font-extrabold text-white hover:bg-[#09a37e] disabled:opacity-60">
          <x-icon name="plus" class="h-4 w-4" /> Buat akun
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function filterUsers(q) {
  q = q.toLowerCase();
  document.querySelectorAll('#users-table .user-row').forEach(row => {
    const match = row.dataset.name.includes(q) || row.dataset.email.includes(q);
    row.style.display = match ? '' : 'none';
  });
}
function filterRole(role) {
  document.querySelectorAll('.user-filter-btn').forEach(b => {
    b.classList.toggle('active', b.dataset.role === role);
    b.classList.toggle('border-[#e2e8e5]', b.dataset.role === role);
    b.classList.toggle('border-transparent', b.dataset.role !== role);
    b.classList.toggle('text-[#9aa39f]', b.dataset.role !== role);
  });
  document.querySelectorAll('#users-table .user-row').forEach(row => {
    row.style.display = (role === 'all' || row.dataset.role === role) ? '' : 'none';
  });
}

/* ── Tambah Admin ── */
function openAddAdmin() {
  document.getElementById('add-admin-form').reset();
  ['aa-name-err','aa-email-err','aa-password-err','aa-confirm-err'].forEach(id => {
    const el = document.getElementById(id);
    el.textContent = '';
    el.classList.add('hidden');
  });
  document.getElementById('add-admin-modal').hidden = false;
}
function closeAddAdmin() {
  document.getElementById('add-admin-modal').hidden = true;
}
function toggleAaPass(inputId, btn) {
  const input = document.getElementById(inputId);
  const show  = input.type === 'password';
  input.type  = show ? 'text' : 'password';
  btn.textContent = show ? 'Sembunyikan' : 'Lihat';
}

async function submitAddAdmin(event) {
  event.preventDefault();
  const btn = document.getElementById('aa-submit');
  btn.disabled = true;

  // Reset error
  ['aa-name-err','aa-email-err','aa-password-err','aa-confirm-err'].forEach(id => {
    const el = document.getElementById(id);
    el.textContent = '';
    el.classList.add('hidden');
  });

  const form   = document.getElementById('add-admin-form');
  const csrf   = form.querySelector('input[name="_token"]').value;
  const body   = new URLSearchParams({
    _token:                csrf,
    name:                  document.getElementById('aa-name').value,
    email:                 document.getElementById('aa-email').value,
    password:              document.getElementById('aa-password').value,
    password_confirmation: document.getElementById('aa-password-confirmation').value,
  });

  try {
    const res  = await fetch('{{ route("admin.admins.store") }}', { method: 'POST', body, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
    const data = await res.json();

    if (res.ok && data.ok) {
      closeAddAdmin();
      window.notify?.(data.message);
      setTimeout(() => window.location.reload(), 800);
      return;
    }

    // Validasi 422
    if (res.status === 422 && data.errors) {
      const map = { name: 'aa-name-err', email: 'aa-email-err', password: 'aa-password-err' };
      Object.entries(data.errors).forEach(([field, msgs]) => {
        const errId = map[field];
        if (errId) {
          const el = document.getElementById(errId);
          el.textContent = msgs[0];
          el.classList.remove('hidden');
        }
      });
    } else {
      window.notify?.(data.message || 'Terjadi kesalahan. Coba lagi.');
    }
  } catch {
    window.notify?.('Gagal terhubung ke server.');
  } finally {
    btn.disabled = false;
  }
}

// Klik backdrop tutup modal
document.getElementById('add-admin-modal').addEventListener('mousedown', function(e) {
  if (e.target === this) closeAddAdmin();
});
// ESC tutup modal
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') closeAddAdmin();
});

/* ── Menu titik tiga pengguna (panel dipindah ke body: menghindari patokan
      position:fixed yang bergeser di dalam kartu kaca) ── */
function closeAdminMenus() {
  document.querySelectorAll('[data-admin-menu-panel]').forEach((p) => (p.hidden = true));
}
function toggleAdminMenu(btn) {
  const panel = btn._panel || btn.closest('.menu').querySelector('[data-admin-menu-panel]');
  if (!panel) return;
  const willOpen = panel.hidden;
  closeAdminMenus();
  if (!willOpen) return;
  if (panel.parentElement !== document.body) {
    document.body.appendChild(panel);
    btn._panel = panel;
  }
  panel.hidden = false;
  const r = btn.getBoundingClientRect();
  const w = 192;
  panel.style.width = w + 'px';
  panel.style.left = Math.max(8, Math.min(r.right - w, window.innerWidth - w - 8)) + 'px';
  const below = r.bottom + 4;
  panel.style.top = (below + panel.offsetHeight > window.innerHeight - 8 ? Math.max(8, r.top - panel.offsetHeight - 4) : below) + 'px';
}
document.addEventListener('click', function (e) {
  const btn = e.target.closest('[data-admin-menu-btn]');
  if (btn) { toggleAdminMenu(btn); return; }
  if (!e.target.closest('[data-admin-menu-panel]')) closeAdminMenus();
});
window.addEventListener('resize', closeAdminMenus);

/* ── Aksi Pengguna (Titik 3) ── */
async function updateAdminUser(userId, action) {
  if (!confirm('Anda yakin ingin mengubah status/peran pengguna ini?')) return;
  
  const csrf = document.querySelector('input[name="_token"]')?.value || '{{ csrf_token() }}';
  const body = new URLSearchParams({ _token: csrf, _method: 'PATCH', action });

  try {
    const res = await fetch(`/admin/users/${userId}`, { method: 'POST', body, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
    const data = await res.json();
    if (res.ok && data.ok) {
      window.notify?.(data.message);
      setTimeout(() => window.location.reload(), 800);
    } else {
      window.notify?.(data.message || 'Terjadi kesalahan.');
    }
  } catch (err) {
    window.notify?.('Gagal terhubung ke server.');
  }
}

async function resetAdminUserPassword(userId, userName) {
  closeAdminMenus();
  const ok = await rcAdminConfirm(`Buatkan kata sandi sementara untuk ${userName}? Kata sandi lamanya langsung tidak berlaku.`);
  if (!ok) return;
  const csrf = document.querySelector('input[name="_token"]')?.value || '{{ csrf_token() }}';
  const body = new URLSearchParams({ _token: csrf, _method: 'PATCH', action: 'reset_password' });
  try {
    const res = await fetch(`/admin/users/${userId}`, { method: 'POST', body, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
    const data = await res.json();
    if (data.ok && data.temp_password) {
      await rcAdminConfirm(`Kata sandi sementara ${userName}: ${data.temp_password} -- sampaikan langsung ke penggunanya dan minta segera diganti setelah masuk.`);
    } else {
      notify(data.message || 'Gagal mengatur ulang kata sandi.');
    }
  } catch {
    notify('Gagal mengatur ulang kata sandi.');
  }
}

async function deleteAdminUser(userId) {
  if (!confirm('PERINGATAN: Semua file yang dimiliki pengguna ini akan ikut terhapus! Anda yakin ingin menghapus akun ini permanen?')) return;
  
  const csrf = document.querySelector('input[name="_token"]')?.value || '{{ csrf_token() }}';
  const body = new URLSearchParams({ _token: csrf, _method: 'DELETE' });

  try {
    const res = await fetch(`/admin/users/${userId}`, { method: 'POST', body, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
    const data = await res.json();
    if (res.ok && data.ok) {
      window.notify?.(data.message);
      setTimeout(() => window.location.reload(), 800);
    } else {
      window.notify?.(data.message || 'Terjadi kesalahan saat menghapus.');
    }
  } catch (err) {
    window.notify?.('Gagal terhubung ke server.');
  }
}
</script>


