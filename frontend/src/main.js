import {createApp} from 'vue';
import {createRouter, createWebHistory} from 'vue-router';
import App from './App.vue';
import ArticleList from './components/ArticleList.vue';
import ArticleDetail from './components/ArticleDetail.vue';
import ArticleForm from './components/ArticleForm.vue';

const routes = [
    {path: '/', component: ArticleList},
    {path: '/article/:id', component: ArticleDetail, props: true},
    {path: '/create', component: ArticleForm},
    {path: '/edit/:id', component: ArticleForm, props: true}
]

const router = createRouter({
    history: createWebHistory(),
    routes
});

const app = createApp(App);
app.use(router);
app.mount('#app');