import { createApp } from 'vue'
import App from './App.vue'
import components from "@/components/UI/index"
import store from "./store.js";
import directives from "@/directives";
import axios from 'axios'
// import router from './router/router';
// import VueCookies from 'vue-cookies'

axios.defaults.baseURL = (process.env.VUE_APP_BACK_URL || 'http://127.0.0.1:12001').replace(/\/+$/, '') + '/';

const app = createApp(App);
components.forEach(component => {
    app.component(component.name, component); 
    // пройдемся по компонентам из components 
    // и зарегистрируем их с помощью функции component в переменной app
    // для регистрации передаём имя компонента и сам компонент
});
// app.config.globalProperties.$hostname = 'http://imap.uralsk.kz'

// используем кастомные директивы:
directives.forEach(directive => { // пройдемся циклом по массиву с директивами
    app.directive(directive.name, directive) 
})


app.use(store).mount('#app'); 
// через $store.state. доступны все свойства из state в store.js во всех компонентах  
// store Это plugin

//.use(VueCookies, {sameSite: 'Lax'});
// options here
// .use(router) .use(store)