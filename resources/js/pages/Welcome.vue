<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { login } from '@/routes';

type Profile = {
    full_name: string;
    introduction: string;
};

type Project = {
    id: number;
    title: string;
    description: string;
    category: string;
    url: string | null;
    tech_stack: string[];
};

const props = defineProps<{
    profile: Profile;
    projects: Project[];
}>();

const skills = [
    {
        name: 'HTML',
        description: 'Building webpage structures',
        image: '/images/html_logo.png',
    },
    {
        name: 'CSS',
        description: 'Styling and designing web pages',
        image: '/images/css_logo.png',
    },
    {
        name: 'JavaScript',
        description: 'Adding interactivity and logic to the front end',
        image: '/images/js_logo.png',
    },
    {
        name: 'Git & GitHub',
        description: 'Version control and collaboration',
        image: '/images/gg_logo.png',
    },
];

const contactForm = useForm({
    name: '',
    email: '',
    subject: '',
    message: '',
});
const submitted = ref(false);
const mobileMenuOpen = ref(false);

function submitContact() {
    submitted.value = false;
    contactForm.post('/contact', {
        preserveScroll: true,
        onSuccess: () => {
            contactForm.reset();
            submitted.value = true;
        },
    });
}

function closeMobileMenu() {
    mobileMenuOpen.value = false;
}
</script>

<template>
    <Head title="Shaina Dumaplin - Portfolio" />

    <div class="portfolio-page">
        <header class="header">
            <a class="brand" href="#about" aria-label="Shaina Dumaplin home">
                Shaina Dumaplin
            </a>

            <nav class="nav desktop-nav" aria-label="Main navigation">
                <a href="#about">About</a>
                <a href="#skills">Skills</a>
                <a href="#projects">Projects</a>
                <a href="#contact">Contact</a>
                <Link class="nav-auth" :href="login()">Log in</Link>
            </nav>

            <button
                class="menu-toggle"
                type="button"
                :aria-expanded="mobileMenuOpen"
                aria-controls="mobile-menu"
                :aria-label="
                    mobileMenuOpen
                        ? 'Close navigation menu'
                        : 'Open navigation menu'
                "
                @click="mobileMenuOpen = !mobileMenuOpen"
                @keydown.esc="closeMobileMenu"
            >
                ☰
            </button>

            <Transition name="drawer">
                <div
                    v-if="mobileMenuOpen"
                    class="drawer-backdrop"
                    @click.self="closeMobileMenu"
                    @keydown.esc="closeMobileMenu"
                >
                    <aside
                        id="mobile-menu"
                        class="mobile-drawer"
                        aria-label="Mobile navigation"
                    >
                        <div class="drawer-header">
                            <button
                                class="drawer-close"
                                type="button"
                                aria-label="Close navigation menu"
                                @click="closeMobileMenu"
                            >
                                ×
                            </button>
                        </div>
                        <nav
                            class="drawer-nav"
                            aria-label="Mobile navigation links"
                        >
                            <a href="#about" @click="closeMobileMenu">About</a>
                            <a href="#skills" @click="closeMobileMenu"
                                >Skills</a
                            >
                            <a href="#projects" @click="closeMobileMenu">
                                Projects
                            </a>
                            <a href="#contact" @click="closeMobileMenu">
                                Contact
                            </a>
                            <Link
                                class="nav-auth"
                                :href="login()"
                                @click="closeMobileMenu"
                            >
                                Log in
                            </Link>
                        </nav>
                    </aside>
                </div>
            </Transition>
        </header>

        <main>
            <section id="about" class="about">
                <div class="about-img">
                    <img
                        src="/images/profile.jpg"
                        alt="Profile photo of Shaina Dumaplin"
                    />
                </div>
                <div class="about-content">
                    <h2>Hi, I'm</h2>
                    <h1>{{ props.profile.full_name }}</h1>
                    <h3>Aspiring Full Stack Developer</h3>
                    <p>{{ props.profile.introduction }}</p>
                    <p class="tagline">Do the work. Finish what you started.</p>
                    <a href="#skills" class="learn-more-btn">Learn more</a>
                </div>
            </section>

            <section id="skills" class="skills">
                <div class="skills-content">
                    <h2 class="section-title">My<span>Skills</span></h2>
                    <div class="skills-grid">
                        <article
                            v-for="skill in skills"
                            :key="skill.name"
                            class="skill-card"
                        >
                            <img
                                :src="skill.image"
                                :alt="`${skill.name} logo`"
                            />
                            <h3>{{ skill.name }}</h3>
                            <p>{{ skill.description }}</p>
                        </article>
                    </div>
                </div>
            </section>

            <section id="projects" class="projects">
                <h2 class="section-title">My<span>Projects</span></h2>
                <p v-if="props.projects.length === 0" class="projects-empty">
                    No projects added yet.
                </p>
                <div v-else class="projects-container">
                    <article
                        v-for="project in props.projects"
                        :key="project.id"
                        class="project-card"
                    >
                        <div class="project-info">
                            <p class="project-category">
                                {{ project.category.toUpperCase() }}
                            </p>
                            <h3>{{ project.title }}</h3>
                            <p>{{ project.description }}</p>
                            <ul v-if="project.tech_stack.length">
                                <li
                                    v-for="technology in project.tech_stack"
                                    :key="technology"
                                >
                                    {{ technology }}
                                </li>
                            </ul>
                            <a
                                v-if="project.url"
                                class="project-link"
                                :href="project.url"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                View Project
                            </a>
                            <button
                                v-else
                                class="project-link"
                                type="button"
                                disabled
                                title="Project URL has not been added"
                            >
                                View Project
                            </button>
                        </div>
                    </article>
                </div>
            </section>

            <section id="contact" class="contact">
                <h2 class="section-title">Contact<span>Me</span></h2>
                <form
                    class="contact-form"
                    novalidate
                    @submit.prevent="submitContact"
                >
                    <div class="input-box">
                        <label for="name">Name</label>
                        <input
                            id="name"
                            v-model="contactForm.name"
                            type="text"
                            name="name"
                            placeholder="Your full name"
                            :aria-invalid="Boolean(contactForm.errors.name)"
                        />
                        <p
                            v-if="contactForm.errors.name"
                            class="field-error"
                            role="alert"
                        >
                            {{ contactForm.errors.name }}
                        </p>
                    </div>
                    <div class="input-box">
                        <label for="email">Email</label>
                        <input
                            id="email"
                            v-model="contactForm.email"
                            type="email"
                            name="email"
                            placeholder="name@example.com"
                            :aria-invalid="Boolean(contactForm.errors.email)"
                        />
                        <p
                            v-if="contactForm.errors.email"
                            class="field-error"
                            role="alert"
                        >
                            {{ contactForm.errors.email }}
                        </p>
                    </div>
                    <div class="input-box">
                        <label for="subject">Subject</label>
                        <input
                            id="subject"
                            v-model="contactForm.subject"
                            type="text"
                            name="subject"
                            placeholder="What is this about?"
                            :aria-invalid="Boolean(contactForm.errors.subject)"
                        />
                        <p
                            v-if="contactForm.errors.subject"
                            class="field-error"
                            role="alert"
                        >
                            {{ contactForm.errors.subject }}
                        </p>
                    </div>
                    <div class="input-box">
                        <label for="message">Message</label>
                        <textarea
                            id="message"
                            v-model="contactForm.message"
                            name="message"
                            rows="6"
                            placeholder="Your message"
                            :aria-invalid="Boolean(contactForm.errors.message)"
                        ></textarea>
                        <p
                            v-if="contactForm.errors.message"
                            class="field-error"
                            role="alert"
                        >
                            {{ contactForm.errors.message }}
                        </p>
                    </div>
                    <button
                        type="submit"
                        class="send-btn"
                        :disabled="contactForm.processing"
                    >
                        {{
                            contactForm.processing
                                ? 'Sending...'
                                : 'Send Message'
                        }}
                    </button>
                    <p v-if="submitted" class="form-feedback" role="status">
                        Thanks for reaching out! Your message has been received.
                    </p>
                </form>
            </section>
        </main>

        <footer class="footer">
            <p class="copyright">©Shaina Dumaplin - All Rights Reserved</p>
        </footer>
    </div>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

*,
*::before,
*::after {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    text-decoration: none;
    border: none;
    outline: none;
    scroll-behavior: smooth;
    font-family: 'Poppins', sans-serif;
}

.portfolio-page {
    --section-top-padding: 5rem;
    --section-scroll-offset: 5.5rem;

    min-height: 100vh;
    background-color: #1e2124;
    color: #fff;
}

.portfolio-page section {
    min-height: 100vh;
    padding: var(--section-top-padding) 5% 3rem;
    scroll-margin-top: var(--section-scroll-offset);
}

.section-title {
    margin-bottom: 2rem;
    text-align: center;
    font-size: 3rem;
    font-weight: 700;
}

.section-title span {
    color: #fc6119;
}

.header {
    position: sticky;
    top: 0;
    left: 0;
    right: 0;
    z-index: 50;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 2%;
    background: #1e2124;
    border-bottom: 1px solid rgba(124, 122, 108, 0.55);
}

.brand {
    margin-left: 1.25rem;
    color: #3eb7bb;
    text-shadow: 0 0 10px rgba(164, 244, 247, 0.836);
    font-size: 1.5rem;
    font-weight: 700;
}

.nav {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    margin-right: 1.25rem;
}

.nav a {
    color: #d7e5e9;
    font-size: 0.95rem;
    font-weight: 500;
    transition: color 0.3s ease;
}

.nav a:hover {
    color: #fc6119;
}

.nav .nav-auth {
    padding: 0.45rem 1.1rem;
    color: #44a1a4;
    border: 1px solid #3eb7bb;
    border-radius: 999px;
    transition:
        color 0.3s ease,
        background-color 0.3s ease,
        border-color 0.3s ease;
}

.nav .nav-auth:hover {
    color: #1e2124;
    background-color: #3eb7bb;
    border-color: #3eb7bb;
}

.nav a:focus-visible {
    outline: 2px solid #3eb7bb;
    outline-offset: 4px;
}

.menu-toggle {
    display: none;
    color: #3eb7bb;
    background: transparent;
    font-size: 1.8rem;
    line-height: 1;
    cursor: pointer;
}

.drawer-backdrop {
    position: fixed;
    z-index: 100;
    inset: 0;
    background: rgba(0, 0, 0, 0.62);
}

.mobile-drawer {
    position: absolute;
    top: 0;
    right: 0;
    display: flex;
    width: min(85vw, 320px);
    height: 100%;
    flex-direction: column;
    padding: 1.25rem 1.5rem;
    background: #1e2124;
    border-left: 1px solid rgba(62, 183, 187, 0.35);
    box-shadow: -12px 0 35px rgba(0, 0, 0, 0.35);
}

.drawer-header {
    display: flex;
    min-height: 2.5rem;
    align-items: center;
    justify-content: flex-end;
    padding-bottom: 0.75rem;
    border-bottom: 1px solid rgba(124, 122, 108, 0.55);
}

.drawer-close {
    color: #fff;
    background: transparent;
    font-size: 2rem;
    line-height: 1;
    cursor: pointer;
}

.drawer-nav {
    display: flex;
    flex-direction: column;
    align-items: stretch;
    gap: 1.25rem;
    padding-top: 1.5rem;
}

.drawer-nav > a:not(.nav-auth) {
    display: flex;
    min-height: 44px;
    align-items: center;
    padding: 0.75rem;
    color: #d7e5e9;
    font-size: 1rem;
    font-weight: 500;
}

.drawer-nav .nav-auth {
    display: flex;
    width: 100%;
    min-height: 44px;
    align-items: center;
    justify-content: flex-start;
    margin: 0;
    padding: 0.75rem;
    color: #44a1a4;
    border: 1px solid #3eb7bb;
    border-radius: 999px;
}

.drawer-nav .nav-auth:hover {
    color: #1e2124;
    background-color: #3eb7bb;
}

.drawer-enter-active,
.drawer-leave-active {
    transition: opacity 0.25s ease;
}

.drawer-enter-active .mobile-drawer,
.drawer-leave-active .mobile-drawer {
    transition: transform 0.25s ease;
}

.drawer-enter-from,
.drawer-leave-to {
    opacity: 0;
}

.drawer-enter-from .mobile-drawer,
.drawer-leave-to .mobile-drawer {
    transform: translateX(100%);
}

.menu-toggle:focus-visible,
.drawer-close:focus-visible,
.drawer-nav a:focus-visible {
    outline: 2px solid #3eb7bb;
    outline-offset: 4px;
}

.about {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5rem;
}

.about-img img {
    width: clamp(200px, 25vw, 350px);
    aspect-ratio: 1 / 1;
    object-fit: cover;
    border: 2px solid #3eb7bb;
    border-radius: 50%;
    box-shadow: 0 0 20px rgba(62, 183, 187, 0.6);
}

.about-content {
    max-width: 650px;
}

.about-content h1 {
    margin: 0.25rem 0;
    font-size: clamp(2.2rem, 4vw, 3.5rem);
    font-weight: 700;
    line-height: 1.2;
    text-shadow: 0 4px 12px rgba(172, 93, 57, 0.55);
}

.about-content h2 {
    font-size: 2.5rem;
    font-weight: 700;
}

.about-content h3 {
    margin-bottom: 0.8rem;
    color: #fc6119;
    font-size: 1.8rem;
    font-weight: 700;
}

.about-content > p:not(.tagline) {
    font-size: 1rem;
    line-height: 1.8;
}

.tagline {
    margin: 20px 0 30px;
    color: #44a1a4;
    font-size: 1.25rem;
    font-style: italic;
    font-weight: 700;
}

.learn-more-btn {
    display: flex;
    width: 150px;
    min-height: 42px;
    align-items: center;
    justify-content: center;
    color: #d4ebeb;
    background-color: #fc6119;
    border: 1px solid #fc6119;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 600;
    letter-spacing: 1px;
    transition: 0.3s;
}

.learn-more-btn:hover {
    color: #1e2124;
    background-color: #c9b9b0;
    box-shadow: 0 0 25px #ff7a3d;
    transform: scale(1.02);
}

.skills-content {
    width: 100%;
    max-width: 1100px;
    margin: 0 auto;
}

.skills-content > .section-title {
    text-align: center;
}

.skills-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    justify-content: center;
    gap: 2rem;
    width: 100%;
    max-width: 1100px;
    margin: 3rem auto 0;
}

.skill-card {
    display: flex;
    aspect-ratio: 1 / 1;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 0.9rem;
    text-align: center;
    background-color: #2c3847;
    border: 2px solid transparent;
    border-radius: 1.1rem;
    transition: 0.3s;
}

.skill-card:hover {
    border-color: #fc6119;
    box-shadow: 0 10px 25px rgba(252, 97, 25, 0.3);
    transform: translateY(-8px);
}

.skill-card img {
    width: 70px;
    height: 70px;
    margin-bottom: 1rem;
    object-fit: contain;
}

.skill-card h3 {
    margin-bottom: 0.4rem;
    color: #fc6119;
    font-size: 1.35rem;
}

.skill-card p {
    color: #d4d4d4;
    font-size: 0.9rem;
    line-height: 1.5;
}

.projects {
    background-color: #282b2b;
}

.projects-empty {
    max-width: 46rem;
    margin: 0 auto;
    padding: 2rem 1rem;
    color: #9ca3af;
    background: #1e2020;
    border: 1px dashed rgba(237, 238, 234, 0.15);
    border-radius: 0.75rem;
    text-align: center;
}

.projects-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 2rem;
    margin: 0 auto;
}

.project-card {
    display: flex;
    flex: 0 1 330px;
    max-width: 330px;
    flex-direction: column;
    overflow: hidden;
    background-color: #1e2020;
    border: 1px solid #ee6c29;
    border-radius: 8px;
}

.project-info {
    display: flex;
    flex: 1;
    flex-direction: column;
    gap: 0.75rem;
    padding: 1.25rem;
}

.project-category {
    color: #44a1a4;
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.12em;
    text-transform: uppercase;
}

.project-info h3 {
    color: #fc6119;
    font-weight: 700;
}

.project-info p:not(.project-category) {
    color: #d4d4d4;
    line-height: 1.6;
}

.project-info ul {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-top: 0.25rem;
    padding: 0;
    list-style: none;
}

.project-info li {
    padding: 0.2rem 0.6rem;
    color: #44a1a4;
    border: 1px solid #3eb7bb;
    border-radius: 4px;
    font-size: 0.8rem;
}

.project-link {
    display: inline-flex;
    align-self: flex-start;
    margin-top: auto;
    padding: 0.4rem 0.8rem;
    color: #fff;
    background-color: #ee6c29;
    border: 0;
    border-radius: 5px;
    font: inherit;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.2s ease;
}

.project-link:hover:not(:disabled) {
    color: #151616;
    background-color: #f5834a;
}

.project-link:disabled {
    cursor: not-allowed;
}

.contact {
    background-color: #282b2b;
}

.contact-form {
    display: flex;
    max-width: 600px;
    flex-direction: column;
    gap: 1.25rem;
    margin: 0 auto;
}

.input-box {
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
}

.input-box input,
.input-box textarea {
    width: 100%;
    padding: 0.8rem 1rem;
    color: #edeeea;
    background-color: #282b2b;
    border: 1px solid rgba(237, 238, 234, 0.25);
    border-radius: 6px;
    font-size: 1rem;
    transition:
        border-color 0.2s ease,
        box-shadow 0.2s ease;
}

.input-box input::placeholder,
.input-box textarea::placeholder {
    color: rgba(237, 238, 234, 0.4);
}

.input-box input:hover,
.input-box textarea:hover {
    border-color: #fc61197a;
}

.input-box input:focus,
.input-box textarea:focus {
    border-color: #fc6119;
    box-shadow: 0 0 0 3px rgba(238, 108, 41, 0.25);
}

.field-error {
    color: #fc6119;
    font-size: 0.875rem;
}

.send-btn {
    align-self: flex-end;
    padding: 0.85rem 2rem;
    color: #fff;
    background-color: #ee6c29;
    border-radius: 6px;
    font-family: inherit;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition:
        background-color 0.2s ease,
        transform 0.2s ease;
}

.send-btn:hover {
    background-color: #f5834a;
    transform: translateY(-2px);
}

.send-btn:disabled {
    cursor: wait;
    opacity: 0.7;
}

.form-feedback {
    padding: 0.75rem 1rem;
    border: 1px solid rgba(68, 161, 164, 0.4);
    border-radius: 6px;
    background-color: rgba(68, 161, 164, 0.1);
    color: #44a1a4;
    text-align: right;
}

.footer {
    padding: 0.5rem 4%;
    text-align: center;
    background-color: #1e2124;
    border-top: 1px solid rgba(237, 238, 234, 0.15);
}

.copyright {
    color: #8a9199;
    font-size: 0.9rem;
}

@media (max-width: 768px) {
    .portfolio-page {
        --section-top-padding: 4rem;
        --section-scroll-offset: 4rem;
    }

    .header {
        gap: 1rem;
        padding: 0.8rem 4%;
    }

    .brand {
        margin: 0;
        font-size: 1.1rem;
    }

    .desktop-nav {
        display: none;
    }

    .menu-toggle {
        display: block;
    }

    .about {
        flex-direction: column;
        gap: 2rem;
        text-align: center;
    }

    .about-img img {
        width: clamp(200px, 55vw, 300px);
    }

    .about-content h2 {
        font-size: 1.6rem;
    }

    .about-content h1 {
        font-size: clamp(1.9rem, 8vw, 2.6rem);
    }

    .about-content h3 {
        font-size: 1.25rem;
    }

    .learn-more-btn {
        margin: 0 auto;
    }

    .section-title {
        margin-bottom: 1.5rem;
        font-size: 2rem;
    }

    .skills-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
    }

    .about {
        min-height: auto;
    }
}

@media (max-width: 600px) {
    .skills-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.75rem;
        margin-top: 1.5rem;
    }

    .skill-card {
        aspect-ratio: auto;
        padding: 1rem 0.5rem;
        border-radius: 0.8rem;
    }

    .skill-card img {
        width: 48px;
        height: 48px;
        margin-bottom: 0.6rem;
    }

    .skill-card h3 {
        margin-bottom: 0.25rem;
        font-size: 1rem;
    }

    .skill-card p {
        font-size: 0.75rem;
        line-height: 1.3;
    }

    .skill-card:hover {
        transform: translateY(-4px);
    }
}

@media (max-width: 480px) {
    .skills-grid {
        gap: 10px;
    }

    .skill-card {
        padding: 14px 8px;
    }

    .skill-card img {
        width: 44px;
        height: 44px;
    }

    .skill-card h3 {
        font-size: 0.95rem;
    }

    .skill-card p {
        font-size: 0.72rem;
    }
}
</style>
