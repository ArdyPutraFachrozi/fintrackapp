<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fintrack - Profil</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
    <style>
        :root{
            /* warna utama diambil dari desain figma */
            --primary-blue:#0f7dd0;
            --primary-dark:#085b9e;
            --accent-cyan:#40c4ff;
            --panel:#0f73b9;
            --card:#0d5f94;
            --soft-white:#e8f2ff;
        }
        body{
            background: linear-gradient(135deg, #0b63b3, #0f83df);
            min-height: 100vh;
        }
        .bg-blue-custom{
            background: linear-gradient(90deg, #0f72c0, #0a5ca2);
            border-bottom: 4px solid rgba(0,0,0,0.15);
        }
        .nav-link{
            font-size: 1rem;
            transition: transform .2s ease, background-color .2s ease, color .2s ease;
            color:#fff;
            padding: 10px 18px;
            border-radius: 9999px;
        }
        .nav-link:hover{background:rgba(255,255,255,0.12);transform: translateY(-1px);}
        .nav-link.active{color:var(--accent-cyan);font-weight:800;background:rgba(255,255,255,0.12);}
        .glass-panel{
            background: radial-gradient(circle at 0% 0%, rgba(255,255,255,0.22), transparent 55%),
                        radial-gradient(circle at 100% 100%, rgba(0,0,0,0.12), transparent 60%),
                        linear-gradient(135deg, rgba(255,255,255,0.18), rgba(255,255,255,0.06));
            border-radius: 30px;
            border: 1px solid rgba(255,255,255,0.3);
            box-shadow: 0 22px 55px rgba(3,32,63,0.5);
        }
        .profile-wrapper{
            background: linear-gradient(135deg, #58c9ff, #1b7cf2 55%, #0756a2);
            border-radius: 26px;
            padding: 32px;
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.08), 0 14px 32px rgba(5,32,58,0.35);
            position: relative;
            overflow: hidden;
        }
        .profile-wrapper::before{
            content:'';
            position:absolute;
            width:360px;
            height:360px;
            border-radius:50%;
            border:2px solid rgba(255,255,255,0.07);
            top:-80px;
            left:-120px;
        }
        .profile-wrapper::after{
            content:'';
            position:absolute;
            width:420px;
            height:420px;
            border-radius:50%;
            border:2px solid rgba(255,255,255,0.07);
            bottom:-160px;
            right:-140px;
        }
        .avatar-ring{
            width:176px;
            height:176px;
            border-radius:9999px;
            padding:8px;
            background: linear-gradient(180deg,#ffffff,#e7f3ff);
            display:flex;
            align-items:center;
            justify-content:center;
            box-shadow:0 10px 26px rgba(3,32,63,0.25);
        }
        .avatar-inner{
            width:148px;
            height:148px;
            border-radius:9999px;
            overflow:hidden;
            border:7px solid rgba(11,79,122,0.16);
            background:#0d5f94;
        }
        .profile-picture-container{position:relative;display:inline-block}
        .edit-foto-overlay{
            display:none;
            position:absolute;
            bottom:-14px;
            left:50%;
            transform:translateX(-50%);
            background:rgba(11,79,122,0.95);
            color:#fff;
            padding:6px 14px;
            border-radius:9999px;
            font-size:12px;
        }
        .profile-picture-container:hover .edit-foto-overlay{display:flex}
        .profile-name{font-size:3.6rem;font-weight:800;letter-spacing:0.02em;margin-top:10px;color:#fff}
        .profile-username{font-size:1rem;color:rgba(255,255,255,0.88);font-weight:600}
        .bio-box{
            background:#fff;
            border-radius:0.9rem;
            padding:1rem 1.2rem;
            border:3px solid rgba(11,79,122,0.08);
            min-height:110px;
            color:#0f384a;
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.6);
        }
        .form-shell{
            background:linear-gradient(145deg,#f8fbff,#e5f1ff);
            border-radius:18px;
            padding:24px;
            border:1px solid rgba(11,79,122,0.08);
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.9);
        }
        .form-input{
            width:100%;
            padding:0.8rem 1.2rem;
            border-radius:9999px;
            border:2px solid rgba(7,68,109,0.1);
            background:#fff;
            box-shadow:inset 0 1px 0 rgba(255,255,255,0.7);
        }
        .form-label{font-weight:800;color:#0d3b69;margin-bottom:6px;font-size:0.95rem}
        .save-btn{
            padding:1rem 2.8rem;
            border-radius:9999px;
            background:linear-gradient(180deg,#5bb0e6,#1e80b9);
            border:2px solid rgba(2,70,115,0.12);
            color:#fff;
            font-weight:800;
            letter-spacing:0.2px;
            box-shadow:0 10px 24px rgba(14,110,174,0.35);
        }
        .friendlist-card{
            background:#ffffff;
            border-radius:26px;
            padding:1.4rem;
            border:1px solid rgba(11,79,122,0.05);
            box-shadow:0 18px 40px rgba(3,32,63,0.25);
            min-height:620px;
        }
        .friend-item{
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:0.55rem 0.35rem;
            border-bottom:1px solid rgba(11,79,122,0.06);
        }
        .friend-item:last-child{border-bottom:0}
        .friend-avatar{
            width:44px;
            height:44px;
            border-radius:9999px;
            overflow:hidden;
            border:3px solid rgba(20,184,255,0.25);
        }
        .friend-name{font-weight:700;color:#0d3b69;font-size:0.95rem}
        .friend-time{font-size:0.78rem;color:#6b7280;margin-top:2px}
        .success-popup{
            display:none;
            position:fixed;
            top:50%;
            left:50%;
            transform:translate(-50%,-50%);
            background-color:#10b981;
            color:white;
            padding:1.5rem 2rem;
            border-radius:0.5rem;
            z-index:2000;
            box-shadow:0 4px 6px rgba(0, 0, 0, 0.1);
            min-width:300px;
            text-align:center;
        }
        .success-popup.active{display:block;animation:fadeInScale 0.3s ease-out;}
        @keyframes fadeInScale{
            from{transform:translate(-50%,-50%) scale(0.8);opacity:0;}
            to{transform:translate(-50%,-50%) scale(1);opacity:1;}
        }
    </style>
</head>
<body>
    <!-- Top Navigation Bar -->
    <div class="bg-blue-custom text-white py-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center px-4 lg:px-0">
            <div class="text-2xl lg:text-3xl font-black tracking-tight">FINTRACK</div>
            <nav class="flex gap-4 items-center">
                <a href="{{ route('dashboard') }}" class="nav-link">Home</a>
                <a href="{{ route('tabungan.index') }}" class="nav-link">Tabungan</a>
                <a href="{{ route('profil.index') }}" class="nav-link active">Profil</a>
                <button type="button" onclick="openLogoutModal()" class="nav-link">Logout</button>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto py-10 px-4">
        <div class="grid grid-cols-1 lg:grid-cols-[2fr,0.95fr] gap-6 items-start">
            <!-- Kartu utama -->
            <div class="profile-wrapper glass-panel">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start relative z-10">
                    <!-- Preview kiri -->
                    <div class="lg:col-span-5 flex flex-col text-white items-center lg:items-start">
                        <div class="flex items-center gap-6">
                            <div class="profile-picture-container">
                                <button type="button" onclick="document.getElementById('foto_profil_input').click()" class="cursor-pointer block focus:outline-none">
                                    <div class="avatar-ring">
                                        <div class="avatar-inner">
                                            <img id="fotoPreview" src="{{ $user->foto_profil ? Storage::url($user->foto_profil) : '' }}" alt="Profile" class="w-full h-full object-cover {{ $user->foto_profil ? '' : 'hidden' }}">
                                            <div id="fotoPlaceholder" class="w-full h-full {{ $user->foto_profil ? 'hidden' : '' }} flex items-center justify-center">
                                                <i class="fas fa-user text-4xl text-white"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="edit-foto-overlay">Edit Foto</div>
                                </button>
                            </div>
                            <div class="self-center">
                                <p class="text-xs uppercase tracking-widest opacity-90 mb-1">Profil</p>
                                <h2 class="profile-name">{{ strtoupper($user->name) }}</h2>
                                <p class="profile-username">{{ '@'.$user->username }}</p>
                            </div>
                        </div>
                        <p class="mt-6 text-sm opacity-85">Klik foto untuk mengganti</p>
                        <div class="mt-6 w-full max-w-[260px]">
                            <label class="block text-sm font-semibold text-white mb-2">Bio</label>
                            <div class="bio-box">
                                <p class="whitespace-pre-wrap text-sm leading-relaxed">{{ old('bio', $user->bio) ?? 'Belum ada bio' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Form kanan dalam kartu yang sama -->
                    <div class="lg:col-span-7 bg-white/80 rounded-2xl p-1 shadow-xl">
                        <div class="form-shell">
                            <form id="profilForm" action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="keep_foto" value="{{ $user->foto_profil }}">
                                <input type="file" id="foto_profil_input" name="foto_profil" accept=".jpg,.jpeg,.png,image/*" class="hidden">
                            
                                <div>
                                    <label class="block form-label mb-2">Nama</label>
                                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="form-input">
                                </div>

                                <div>
                                    <label class="block form-label mb-2">Username</label>
                                    <input type="text" name="username" value="{{ old('username', $user->username) }}" required class="form-input">
                                </div>

                                <div>
                                    <label class="block form-label mb-2">Email</label>
                                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="form-input">
                                </div>

                                <div>
                                    <label class="block form-label mb-2">Sandi</label>
                                    <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah" class="form-input">
                                </div>

                                <div>
                                    <label class="block form-label mb-2">Bio</label>
                                    <textarea name="bio" rows="3" placeholder="Tulis bio Anda" class="form-input" style="min-height:96px">{{ old('bio', $user->bio) }}</textarea>
                                </div>

                                <div class="flex justify-center pt-2">
                                    <button type="submit" class="save-btn">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Friendlist -->
            <div class="friendlist-card lg:col-span-1 self-start lg:sticky lg:top-24">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold text-gray-800">Friendlist</h3>
                    <button onclick="openAddFriendModal()" class="w-9 h-9 bg-blue-500 text-white rounded-full flex items-center justify-center hover:bg-blue-600 shadow">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                <div class="space-y-3 max-h-[560px] overflow-y-auto pr-1 friendlist">
                    @forelse($friends as $friend)
                        <div class="friend-item">
                            <div class="flex items-center gap-3">
                                <div class="friend-avatar overflow-hidden bg-gray-200">
                                    @if($friend->foto_profil)
                                        <img src="{{ Storage::url($friend->foto_profil) }}" alt="{{ $friend->name }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <i class="fas fa-user text-gray-400"></i>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <p class="friend-name">{{ $friend->name }}</p>
                                    <p class="friend-time">{{ $friend->pivot->updated_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <button onclick="removeFriend({{ $friend->id }})" class="text-red-500 hover:text-red-700">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-4">Belum ada teman</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Add Friend -->
    <div id="addFriendModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold">Tambah Teman</h3>
                <button onclick="closeAddFriendModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form action="{{ route('profil.addFriend') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" placeholder="Masukkan email teman" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded-lg font-medium hover:bg-blue-600">
                    Tambah
                </button>
            </form>
        </div>
    </div>

    <!-- Modal Logout -->
    <div id="logoutModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl p-6 w-full max-w-sm mx-4 shadow-xl">
            <p class="text-lg font-semibold text-gray-800 mb-4 text-center">Yakin ingin logout?</p>
            <div class="flex gap-3">
                <button onclick="confirmLogout()" class="flex-1 bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700">Ya</button>
                <button onclick="closeLogoutModal()" class="flex-1 bg-gray-200 text-gray-800 py-2 rounded-lg font-medium hover:bg-gray-300">Tidak</button>
            </div>
        </div>
    </div>

    <form id="logoutForm" method="POST" action="{{ url('/logout') }}" class="hidden">
        @csrf
    </form>

    <!-- Success Popup -->
    <div id="successPopup" class="success-popup">
        <div class="flex items-center gap-2 justify-center">
            <i class="fas fa-check-circle"></i>
            <span id="successMessage">Berhasil!</span>
        </div>
    </div>

    <script>
        function openAddFriendModal() {
            document.getElementById('addFriendModal').classList.remove('hidden');
            document.getElementById('addFriendModal').classList.add('flex');
        }

        function closeAddFriendModal() {
            document.getElementById('addFriendModal').classList.add('hidden');
            document.getElementById('addFriendModal').classList.remove('flex');
        }

        // Preview foto sebelum disubmit
        const fotoInput = document.getElementById('foto_profil_input');
        const fotoPreview = document.getElementById('fotoPreview');
        const fotoPlaceholder = document.getElementById('fotoPlaceholder');

        if (fotoInput) {
            fotoInput.addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = function(e) {
                    fotoPreview.src = e.target.result;
                    fotoPreview.classList.remove('hidden');
                    if (fotoPlaceholder) {
                        fotoPlaceholder.classList.add('hidden');
                    }
                };
                reader.readAsDataURL(file);
            });
        }

        function removeFriend(friendId) {
            if (confirm('Apakah Anda yakin ingin menghapus teman ini?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ url("/profil/friend") }}/' + friendId + '/remove';
                
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
                
                form.appendChild(csrfInput);
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Show success popup if there's a success message
        @if(session('success'))
            showSuccessPopup('{{ session("success") }}');
        @endif

        function showSuccessPopup(message) {
            document.getElementById('successMessage').textContent = message;
            document.getElementById('successPopup').classList.add('active');
            setTimeout(() => {
                document.getElementById('successPopup').classList.remove('active');
            }, 3000);
        }

        // Close modal when clicking outside
        document.getElementById('addFriendModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeAddFriendModal();
            }
        });

        // Logout modal handlers
        function openLogoutModal() {
            const modal = document.getElementById('logoutModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function closeLogoutModal() {
            const modal = document.getElementById('logoutModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        function confirmLogout() {
            const form = document.getElementById('logoutForm');
            if (!form) return;
            const token = form.querySelector('input[name="_token"]').value;
            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                credentials: 'same-origin',
            }).finally(() => {
                window.location.href = '{{ url("/") }}';
            });
        }
    </script>
</body>
</html>

