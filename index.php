<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Simple Chat Room</title>
  <script src="vue.global.prod.js"></script>
  <style>
    :root {
      font-family: Arial, sans-serif;
      color: #20243a;
      background: #f3f5fb;
      font-synthesis: none;
    }

    * { box-sizing: border-box; }

    body {
      min-height: 100vh;
      margin: 0;
      display: grid;
      place-items: center;
      padding: 28px 16px;
      background: linear-gradient(135deg, #eef2ff, #f8f9fc 55%, #e8f4ff);
    }

    #app { width: 100%; display: flex; justify-content: center; }
    button, input { font: inherit; }

    .container {
      width: min(100%, 980px);
      min-height: 540px;
      overflow: hidden;
      background: #fff;
      border: 1px solid #e8eaf2;
      border-radius: 20px;
      box-shadow: 0 24px 70px rgba(37, 49, 90, .13);
    }

    .container.auth-container { width: min(100%, 560px); }

    .auth-layout {
      min-height: 540px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .brand-mark {
      width: 54px;
      height: 54px;
      display: grid;
      place-items: center;
      margin-bottom: 30px;
      border-radius: 16px;
      background: rgba(255,255,255,.17);
      font-size: 27px;
    }

    .auth-panel {
      width: min(100%, 460px);
      padding: 42px;
    }

    .auth-panel h2 { margin: 0 0 8px; font-size: 27px; }
    .subtitle { margin: 0 0 30px; color: #777d91; line-height: 1.5; }
    .field { display: block; margin-bottom: 18px; }
    .field span { display: block; margin-bottom: 8px; color: #4a5065; font-size: 14px; font-weight: 700; }

    input {
      width: 100%;
      height: 46px;
      padding: 0 14px;
      border: 1px solid #dfe2eb;
      border-radius: 9px;
      outline: none;
      background: #fff;
      transition: border-color .2s, box-shadow .2s;
    }

    input:focus { border-color: #5968d8; box-shadow: 0 0 0 3px rgba(89,104,216,.13); }
    input::placeholder { color: #a4a8b5; }

    .button {
      min-height: 44px;
      padding: 0 18px;
      border: 0;
      border-radius: 9px;
      cursor: pointer;
      font-weight: 700;
      transition: background .2s, transform .2s;
    }

    .button:hover { transform: translateY(-1px); }
    .button-primary { color: #fff; background: #4f5fc9; }
    .button-primary:hover { background: #3e4eb4; }
    .button-secondary { color: #4855b4; background: #eef0ff; }
    .button-secondary:hover { background: #e1e5ff; }
    .auth-actions { display: flex; gap: 12px; margin-top: 8px; }
    .auth-actions .button { flex: 1; }
    .info { min-height: 20px; margin: 18px 0 0; color: #4f5fc9; font-size: 14px; }
    .info:empty { display: none; }

    .home-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 22px 28px;
      border-bottom: 1px solid #eceef4;
    }

    .home-title { display: flex; align-items: center; gap: 12px; }
    .home-title .brand-mark { width: 42px; height: 42px; margin: 0; border-radius: 12px; color: #4f5fc9; background: #eef0ff; font-size: 21px; }
    .home-title h1 { margin: 0; font-size: 21px; }
    .home-title p { margin: 4px 0 0; color: #81869a; font-size: 13px; }
    .profile-panel { max-width: 620px; margin: 0 auto; padding: 28px; }
    .profile-panel h2 { margin: 0 0 8px; font-size: 19px; }
    .profile-panel .subtitle { margin-bottom: 24px; }
    .profile-actions { display: flex; gap: 12px; margin-top: 8px; }
    .profile-actions .button { min-width: 120px; }
    .home-content { display: grid; grid-template-columns: 250px 1fr; min-height: 460px; }

    .sidebar { padding: 24px 20px; border-right: 1px solid #eceef4; background: #fbfbfd; }
    .sidebar h2 { margin: 0 0 18px; font-size: 15px; }
    .user-list { margin: 0; padding: 0; list-style: none; }
    .user-list li { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 11px 0; border-bottom: 1px solid #eff0f5; color: #51566a; font-size: 14px; }
    .status { display: flex; align-items: center; gap: 6px; color: #888da0; font-size: 12px; }
    .status::before { width: 7px; height: 7px; border-radius: 50%; background: #bcc1cf; content: ""; }
    .status.online { color: #289568; }
    .status.online::before { background: #38b982; }
    .empty-users { color: #888da0; font-size: 13px; }

    .chat-panel { display: flex; min-width: 0; flex-direction: column; padding: 24px; }
    .chat-heading { margin: 0 0 18px; font-size: 16px; }
    .chat-box { flex: 1; min-height: 300px; max-height: 390px; overflow-y: auto; padding: 16px; border: 1px solid #e8eaf2; border-radius: 12px; background: #fafbfe; }
    .message { width: fit-content; max-width: 85%; margin: 0 0 12px; padding: 10px 12px; border-radius: 10px; background: #eef0ff; overflow-wrap: anywhere; }
    .message strong { display: block; margin-bottom: 4px; color: #4f5fc9; font-size: 12px; }
    .message-text { color: #34394c; font-size: 14px; line-height: 1.5; }
    .chat-compose { display: flex; gap: 10px; margin-top: 14px; }
    .chat-compose input { flex: 1; }

    @media (max-width: 700px) {
      body { display: block; padding: 16px 10px; }
      .container { min-height: auto; border-radius: 15px; }
      .auth-layout { min-height: auto; }
      .auth-panel { padding: 32px 26px; }
      .home-content { grid-template-columns: 1fr; }
      .sidebar { border-right: 0; border-bottom: 1px solid #eceef4; }
      .home-header { padding: 18px; }
      .profile-panel { padding: 24px 18px; }
      .chat-panel { padding: 18px; }
    }

    @media (max-width: 390px) {
      .auth-actions { flex-direction: column; }
      .home-header { align-items: flex-start; gap: 12px; }
      .home-header > .button { padding: 0 12px; }
      .chat-compose { flex-direction: column; }
    }
  </style>
</head>
<body>
<div id="app">
<div class="container" :class="{'auth-container': !loggedIn}">
  <div v-if="!loggedIn" class="auth-layout">
    <section class="auth-panel">
      <template v-if="authView === 'login'">
        <h2>Login</h2>
        <p class="subtitle">Masukkan username dan password untuk melanjutkan.</p>
        <form @submit.prevent="login">
          <label class="field">
            <span>Username</span>
            <input v-model.trim="username" autocomplete="username" placeholder="Masukkan username" required>
          </label>
          <label class="field">
            <span>Password</span>
            <input v-model="password" type="password" autocomplete="current-password" placeholder="Masukkan password" required>
          </label>
          <div class="auth-actions">
            <button class="button button-primary" type="submit">Login</button>
            <button class="button button-secondary" type="button" @click="showRegister">Register</button>
          </div>
        </form>
      </template>

      <template v-else>
        <h2>Registrasi</h2>
        <p class="subtitle">Buat akun baru untuk bergabung ke ruang chat.</p>
        <form @submit.prevent="register">
          <label class="field">
            <span>Username</span>
            <input v-model.trim="username" autocomplete="username" placeholder="Buat username" required>
          </label>
          <label class="field">
            <span>Password</span>
            <input v-model="password" type="password" autocomplete="new-password" placeholder="Buat password" required>
          </label>
          <div class="auth-actions">
            <button class="button button-primary" type="submit">Daftar</button>
            <button class="button button-secondary" type="button" @click="showLogin">Kembali</button>
          </div>
        </form>
      </template>
      <p class="info" role="status">{{ info }}</p>
    </section>
  </div>

  <section v-else>
    <header class="home-header">
      <div class="home-title">
        <div class="brand-mark" aria-hidden="true">💬</div>
        <div>
          <h1>Home</h1>
          <p>Halo, {{ user.username }}</p>
        </div>
      </div>
    </header>

    <form class="profile-panel" @submit.prevent="updateProfile">
      <h2>Profil Pengguna</h2>
      <p class="subtitle">Perbarui username atau password akun Anda.</p>
      <label class="field">
        <span>Username</span>
        <input v-model.trim="profileUsername" autocomplete="username" maxlength="50" required>
      </label>
      <label class="field">
        <span>Password</span>
        <input v-model="newPassword" type="password" autocomplete="new-password" placeholder="Kosongkan jika tidak ingin mengubah password">
      </label>
      <div class="profile-actions">
        <button class="button button-primary" type="submit">Ubah</button>
        <button class="button button-secondary" type="button" @click="logout">Logout</button>
      </div>
      <p class="info" role="status">{{ info }}</p>
    </form>

    <div class="home-content">
      <aside class="sidebar">
        <h2>Pengguna</h2>
        <ul class="user-list">
          <li v-for="u in users" :key="u.username">
            <span>{{ u.username }}</span>
            <span class="status" :class="{online: u.status === 'online'}">{{ u.status }}</span>
          </li>
        </ul>
        <p v-if="users.length === 0" class="empty-users">Belum ada pengguna.</p>
      </aside>

      <main class="chat-panel">
        <h2 class="chat-heading">Ruang Chat</h2>
        <div class="chat-box" aria-live="polite">
          <div v-for="msg in messages" :key="msg.id" class="message">
            <strong>{{ msg.username }}</strong>
            <span class="message-text">{{ msg.message }}</span>
          </div>
        </div>
        <form class="chat-compose" @submit.prevent="sendMessage">
          <input v-model="newMessage" placeholder="Tulis pesan..." aria-label="Tulis pesan">
          <button class="button button-primary" type="submit">Kirim</button>
        </form>
      </main>
    </div>
  </section>
</div>
</div>

<script>
const { createApp } = Vue;
createApp({
  data() {
    return {
      username: '',
      password: '',
      profileUsername: '',
      newPassword: '',
      authView: 'login',
      info: '',
      loggedIn: false,
      user: {},
      newMessage: '',
      messages: [],
      users: [],
      messageRefresh: null,
      userRefresh: null
    }
  },
  methods: {
    showRegister() {
      this.authView = 'register';
      this.info = '';
    },
    showLogin() {
      this.authView = 'login';
      this.info = '';
    },
    register() {
      fetch('backend/register.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({username: this.username, password: this.password})
      }).then(r => r.json()).then(d => {
        this.info = d.message;
        if (d.status === 'success') {
          this.authView = 'login';
          this.password = '';
        }
      }).catch(() => {
        this.info = 'Tidak dapat memproses registrasi. Periksa koneksi server dan database.';
      });
    },
    login() {
      fetch('backend/login.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({username: this.username, password: this.password})
      }).then(r => r.json()).then(d => {
        if (d.status === 'success') {
          this.loggedIn = true;
          this.user = d.user;
          this.profileUsername = d.user.username;
          this.info = '';
          this.loadMessages();
          this.loadUsers();
          this.messageRefresh = setInterval(() => this.loadMessages(), 2000);
          this.userRefresh = setInterval(() => this.loadUsers(), 5000);
        } else {
          this.info = d.message;
        }
      }).catch(() => {
        this.info = 'Tidak dapat memproses login. Periksa koneksi server dan database.';
      });
    },
    updateProfile() {
      fetch('backend/update_profile.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
          username: this.profileUsername,
          password: this.newPassword
        })
      }).then(r => r.json()).then(d => {
        this.info = d.message;
        if (d.status === 'success') {
          this.user.username = d.user.username;
          this.profileUsername = d.user.username;
          this.newPassword = '';
          this.loadUsers();
        }
      }).catch(() => {
        this.info = 'Tidak dapat menghubungi server untuk mengubah profil.';
      });
    },
    loadMessages() {
      fetch('backend/get_messages.php')
        .then(r => r.json())
        .then(data => this.messages = data);
    },
    loadUsers() {
      fetch('backend/get_users.php')
        .then(r => r.json())
        .then(data => this.users = data);
    },
    sendMessage() {
      if (this.newMessage.trim() === '') return;
      fetch('backend/send_message.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({user_id: this.user.id, message: this.newMessage})
      }).then(() => {
        this.newMessage = '';
        this.loadMessages();
      });
    },
    logout() {
      fetch('backend/logout.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'}
      }).then(r => r.json()).then(d => {
        if (d.status !== 'success') {
          this.info = d.message || 'Logout gagal.';
          return;
        }
        clearInterval(this.messageRefresh);
        clearInterval(this.userRefresh);
        this.loggedIn = false;
        this.user = {};
        this.username = '';
        this.password = '';
        this.profileUsername = '';
        this.newPassword = '';
        this.messages = [];
        this.users = [];
        this.authView = 'login';
        this.info = '';
      }).catch(() => {
        this.info = 'Tidak dapat menghubungi server untuk logout.';
      });
    }
  }
}).mount('#app');
</script>
</body>
</html>
