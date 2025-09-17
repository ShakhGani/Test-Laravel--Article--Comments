<template>
    <div class="article-list">
        <h1>Статьи</h1>
        <div v-if="loading">Загрузка...</div>
        <div v-else-if="error" class="error">{{ error }}</div>
        <div v-else>
            <div v-for="article in articles" :key="article.id" class="article-item">
                <h2>
                    <router-link :to="`/article/${article.id}`">{{ article.title }}</router-link>
                </h2>
                <p>Автор: {{ article.author || 'Anonymous' }}</p>
                <p>Создана: {{ formatDate(article.created_at) }}</p>
                <div class="actions">
                    <router-link :to="`/edit/${article.id}`" class="btn btn-primary">Изменить</router-link>
                    <button @click="deleteArticle(article.id)" class="btn btn-danger">Удалить</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios';
const API_URL = 'http://localhost:8000/api';

export default {
    name: 'ArticleList',
    data() {
        return {
            articles: [],
            loading: true,
            error: null,
        };
    },
    async mounted() {
        this.fetchArticles();
    },
    methods: {
        async fetchArticles() {
            try {
                this.loading = true;
                const response = await axios.get(`${API_URL}/articles/`);
                this.articles = response.data;
            } catch (error) {
                this.error = 'Не удалось загрузить статьи.';
                console.error(error);
            } finally {
                this.loading = false;
            }
        },
        formatDate(dateString) {
            return new Date(dateString).toLocaleDateString();
        },
        async deleteArticle(id) {
            if (confirm('Вы уверены, что хотите удалить эту статью?')) {
                try {
                    await axios.delete(`${API_URL}/articles/${id}/`);
                    this.articles = this.articles.filter(article => article.id !== id);
                } catch (error) {
                    alert('Не удалось удалить статью.');
                    console.error(error);
                }
            }
        },
    }
};
</script>