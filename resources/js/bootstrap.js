import axios from 'axios';

window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
window.axios.defaults.withCredentials = true;

const csrf = document.head.querySelector('meta[name="csrf-token"]');
if (csrf) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = csrf.content;
}

const bearer = document.head.querySelector('meta[name="api-bearer-token"]');
if (bearer?.content) {
    window.axios.defaults.headers.common.Authorization = `Bearer ${bearer.content}`;
}
