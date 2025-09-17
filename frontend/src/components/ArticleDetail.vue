<template>
    <div class="article-detail">
        <div v-if="loading" class="loading">Загрузка...</div>
        <div v-else-if="error" class="error">{{ error }}</div>
        <div v-else>
            <div class="article-card card">
                <h1>{{ article.title }}</h1>
                <p class="author">Автор: {{ article.author || 'Аноним' }}</p>
                <p class="date">Создана: {{ formatDate(article.created_at) }}</p>
                <div class="content">
                    {{ article.content }}
                </div>
            </div>

            <div class="comments-section">
                <h2>Комментарии</h2>
                <div v-if="article.comments && article.comments.length">
                    <div v-for="comment in article.comments" :key="comment.id" class="comment-item">
                        <p><strong>{{ comment.author || 'Аноним' }}</strong> - {{ formatDate(comment.created_at) }}</p>
                        <p>{{ comment.text }}</p>
                        <button @click="deleteComment(comment.id)" class="btn btn-danger btn-sm">Удалить</button>
                    </div>
                </div>
                <p v-else>Пока нет комментарии.</p>
            </div>

            <div class="add-comment card">
                <h3>Добавить комментарий</h3>
                <form @submit.prevent="submitComment">
                    <div class="form-group">
                        <label class="form-label">Имя (необязательно)</label>
                        <input v-model="commentAuthor" class="form-input" placeholder="Ваше имя" />
                    </div>
                    <div class="form-group">
                        <label class="form-label">Комментарий *</label>
                        <textarea v-model="commentText" class="form-textarea" required placeholder="Ваш комментарий"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Добавить комментарий</button>
                </form>
            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios';
const API_URL = 'http://localhost:8000/api';

export default {
    name: 'ArticleDetail',
    props: ['id'],
    data() {
        return {
            article: null,
            loading: true,
            error: null,
            commentAuthor: '',
            commentText: '',
        };
    },
    async mounted() {
        this.fetchArticle();
    },
    methods: {
        async fetchArticle() {
            try {
                this.loading = true;
                const response = await axios.get(`${API_URL}/articles/${this.id}/`);
                this.article = response.data;
            } catch (error) {
                this.error = 'Не удалось загрузить статью.';
                console.error(error);
            } finally {
                this.loading = false;
            }
        },
        formatDate(dateString) {
            return new Date(dateString).toLocaleString();
        },
        async submitComment() {
            try {
                const response = await axios.post(`${API_URL}/articles/${this.id}/comments/`, {
                    author: this.commentAuthor,
                    text: this.commentText,
                });
                this.article.comments.unshift(response.data);
                this.commentAuthor = '';
                this.commentText = '';
            } catch (error) {
                alert('Не удалось отправить комментарий.');
                console.error(error);
            }
        },
        async deleteComment(commentId) {
            if (confirm('Вы уверены, что хотите удалить этот комментарий?')) {
                try {
                    await axios.delete(`${API_URL}/comments/${commentId}/`);
                    this.article.comments = this.article.comments.filter(comment => comment.id !== commentId);
                } catch (error) {
                    alert('Не удалось удалить комментарий.');
                    console.error(error);
                }
            }
        },
    }
};
</script>