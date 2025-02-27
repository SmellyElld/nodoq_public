import { defineStore } from 'pinia';
import { ref } from 'vue';
import { useRouter } from 'vue-router';

export const useAuthStore = defineStore('auth', () => {
  const user = ref(null);
  const router = useRouter();

  const login = (email, password) => {
    // Dummy data for demonstration
    const users = [
      { id: 1, name: 'Johan Andersson', email: 'johan@example.com', password: 'oldpassword2', role: 'administrator' },
      { id: 2, name: 'Kiosk Användare', email: 'kiosk@example.com', password: 'kioskpassword', role: 'kiosk' },
      { id: 3, name: 'Waldemar', email: 'waldemar@example.com', password: 'abc123', role: 'user' }
    ];

    const foundUser = users.find(u => u.email === email && u.password === password);
    if (foundUser) {
      user.value = foundUser;
      localStorage.setItem('user', JSON.stringify(foundUser));
      router.push('/home');
    } else {
      alert('Fel e-post eller lösenord');
    }
  };

  const logout = () => {
    user.value = null;
    localStorage.removeItem('user');
    router.push('/login');
  };

  const isAuthenticated = () => {
    return user.value !== null;
  };

  return {
    user,
    login,
    logout,
    isAuthenticated
  };
});