<template>
    <div class="article-form">
        <h1>{{ isEdit ? 'Изменить' : 'Создать' }} статью</h1>
        <form @submit.prevent="submitForm">
            <div class="form-group">
                <label class="form-label">Заголовок *</label>
                <input v-model="form.title" class="form-input" required placeholder="Заголовок статьи" />
            </div>
            <div class="form-group">
                <label class="form-label">Автор (необязательно)</label>
                <input v-model="form.author" class="form-input" placeholder="Ваше имя" />
            </div>
            <div class="form-group">
                <label class="form-label">Контент *</label>
                <textarea v-model="form.content" class="form-textarea" required placeholder="Контент статьи"></textarea>
            </div>

            <div class="form-actions">
                <button class="btn btn-primary" type="submit">{{ isEdit ? 'Обновить' : 'Создать' }} статью</button>
                <router-link to="/" class="btn">Отмена</router-link>
            </div>
        </form>
    </div>
</template>

<script>
import axios from 'axios';
const API_URL = 'http://localhost:8000/api';

export default {
    name: 'ArticleForm',
    props: ['id'],
    data() {
        return {
            form: {
                title: '',
                author: '',
                content: '',
            },
            loading: false,
            error: null,
        }
    },
    computed: {
        isEdit() {
            return !!this.id;
        }
    },
    async mounted() {
        if (this.isEdit) {
            this.fetchArticle();
        }
    },
    methods: {
        async fetchArticle() {
            try {
                const response = await axios.get(`${API_URL}/articles/${this.id}/`);
                this.form = {
                    title: response.data.title,
                    author: response.data.author,
                    content: response.data.content,
                }
            } catch (error) {
                this.error = 'Не удалось загрузить статью.';
                console.error(error);
            }
        },
        async submitForm() {
            try {
                this.loading = true;
                if (this.isEdit) {
                    await axios.put(`${API_URL}/articles/${this.id}/`, this.form);
                    alert('Статья успешно обновлена.');
                } else {
                    await axios.post(`${API_URL}/articles/`, this.form);
                    alert('Статья успешно создана.');
                }
                this.$router.push('/');
            } catch (error) {
                this.error = 'Не удалось отправить форму.';
                console.error(error);
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>