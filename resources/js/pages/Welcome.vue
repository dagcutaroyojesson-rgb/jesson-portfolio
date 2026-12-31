<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard, login } from '@/routes';
import { ref } from 'vue';

const contactNotice = ref(false);

interface Project {
    id: number;
    title: string;
    description: string;
    technologies: string | null;
    image: string | null;
    link: string | null;
}

defineProps<{
    projects: Project[];
}>();
</script>

<template>
    <Head title="My Portfolio" />
    <div class="portfolio-page">
        <!-- Navigation Bar -->
        <nav class="navbar">
            <div class="nav-logo">My Portfolio</div>

            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#experience">Experience</a></li>
                <li><a href="#contact">Contact</a></li>
                <li>
                    <Link v-if="$page.props.auth.user" :href="dashboard()"
                        >Dashboard</Link
                    ><Link v-else :href="login()">Owner Login</Link>
                </li>
            </ul>
        </nav>

        <!-- Profile and Introduction -->
        <section id="home" class="intro">
            <img
                src="/images/jesson.jpe"
                alt="Profile Photo"
                class="profile-photo"
            />

            <div class="intro-text">
                <h1>Hi, I'm Jesson R. Dagcuta</h1>

                <p class="tagline">Aspiring IS Professional</p>

                <p class="introduction">
                    I'm a 3rd-year BSIS student interested in technology and
                    business. I'm passionate about learning new skills, gaining
                    experiences and improving myself through different
                    challenges.
                </p>

                <a href="#about" class="learn-more">Learn More</a>
            </div>
        </section>

        <!-- About Me -->
        <section id="about" class="about">
            <h2>About Me</h2>

            <p>
                I am a student who enjoys learning about business and
                technology. I am continuously developing my skills through
                academic projects and personal learning experiences.
            </p>

            <div class="about-container">
                <div class="about-card">
                    <h3>My Hobbies and Interests</h3>

                    <ul>
                        <li>Business</li>
                        <li>Playing Mobile Games</li>
                        <li>Dancing TikTok</li>
                        <li>Watching Movies</li>
                    </ul>
                </div>

                <div class="about-card">
                    <h3>My Goals</h3>

                    <p>
                        My goal is to develop my skills in Information Systems
                        and use what I learn to help businesses through
                        technology.
                    </p>
                </div>
            </div>

            <div class="background">
                <h3>My Background</h3>

                <p>
                    I am currently a 3rd-year student pursuing a Bachelor of
                    Science in Information Systems. I am gaining knowledge and
                    experience through different academic projects and
                    activities.
                </p>
            </div>
        </section>

        <!-- Skills -->
        <section id="skills" class="skills">
            <h2>My Skills</h2>

            <div class="skills-container">
                <div class="skill-card">
                    <h3>Networking</h3>
                    <p>
                        Building meaningful professional relationships across
                        industries.
                    </p>
                </div>

                <div class="skill-card">
                    <h3>Decision-Making</h3>
                    <p>
                        Analyzing data quickly to make informed operational
                        choices.
                    </p>
                </div>

                <div class="skill-card">
                    <h3>Strategic Thinking</h3>
                    <p>
                        Planning long-term goals and identifying market
                        opportunities.
                    </p>
                </div>

                <div class="skill-card">
                    <h3>Financial Literacy</h3>
                    <p>
                        Reading basic financial statements, budgeting, and
                        forecasting cash flow.
                    </p>
                </div>

                <div class="skill-card">
                    <h3>Tech Literacy</h3>
                    <p>
                        Leveraging tools, software, and platforms to streamline
                        operations and drive growth.
                    </p>
                </div>

                <div class="skill-card">
                    <h3>Business Analysis</h3>
                    <p>
                        Understanding market trends, consumer needs, and
                        business processes.
                    </p>
                </div>
            </div>
        </section>

        <!-- Projects -->
        <section id="projects" class="projects">
            <h2>My Projects</h2>

            <p v-if="projects.length === 0">No projects available yet.</p>

            <div class="projects-container">
                <div
                    v-for="project in projects"
                    :key="project.id"
                    class="project-card"
                >
                    <img
                        v-if="project.image"
                        :src="project.image"
                        :alt="project.title"
                        style="width: 100%; border-radius: 8px"
                    />

                    <h3>{{ project.title }}</h3>

                    <p>{{ project.description }}</p>

                    <p v-if="project.technologies" class="technologies">
                        <strong>Technologies:</strong>
                        {{ project.technologies }}
                    </p>

                    <a
                        v-if="project.link"
                        :href="project.link"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        View Project
                    </a>
                </div>
            </div>
        </section>
        <!-- Education and Experience -->
        <section id="experience" class="experience">
            <h2>Education and Experience</h2>

            <p class="experience-intro">
                My educational background and learning experiences have helped
                me develop my knowledge and skills in business and technology.
            </p>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Education / Experience</th>
                            <th>Institution / Platform</th>
                            <th>Details</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>Bachelor of Science in Information Systems</td>
                            <td>Caraga State University - Ampayon Campus</td>
                            <td>Currently pursuing my degree</td>
                        </tr>

                        <tr>
                            <td>Web Development</td>
                            <td>Academic Projects</td>
                            <td>Learning HTML and CSS to build websites</td>
                        </tr>

                        <tr>
                            <td>Portfolio Development</td>
                            <td>Personal Project</td>
                            <td>
                                Creating a personal portfolio using HTML and CSS
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Contact -->
        <section id="contact" class="contact">
            <h2>Contact Me</h2>

            <p class="contact-intro">
                Feel free to contact me for questions or opportunities.
            </p>

            <form class="contact-form" @submit.prevent="contactNotice = true">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Enter your name"
                        required
                    />
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        required
                    />
                </div>

                <div class="form-group">
                    <label for="subject">Subject</label>
                    <input
                        type="text"
                        id="subject"
                        name="subject"
                        placeholder="Enter the subject"
                        required
                    />
                </div>

                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea
                        id="message"
                        name="message"
                        rows="6"
                        placeholder="Write your message here"
                        required
                    ></textarea>
                </div>

                <button type="submit" class="send-button">Send Message</button>
                <p v-if="contactNotice" role="status">
                    Contact submission is not connected yet.
                </p>
            </form>
        </section>

        <!-- Footer -->
        <footer class="footer">
            <p>&copy; 2026 Jesson R. Dagcuta. All rights reserved.</p>
            <p>Designed and developed by Jesson R. Dagcuta.</p>
        </footer>
    </div>
</template>

<style scoped>
* {
    box-sizing: border-box;
}

.portfolio-page {
    margin: 0;
    width: 100%;
    max-width: 100%;
    font-family: Georgia, serif;
    background-color: #e3f0e8;
    color: #333;
}

/* Navigation Bar */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 40px;
    background-color: #ffffff;
    border-bottom: 2px solid #c5d9cc;
}

.nav-logo {
    font-size: 24px;
    font-weight: bold;
}

.nav-links {
    display: flex;
    gap: 25px;
    list-style: none;
    margin: 0;
    padding: 0;
}

.nav-links a {
    color: #333;
    text-decoration: none;
    font-weight: bold;
}

.nav-links a:hover {
    color: #50745d;
}

/* Profile and Introduction */
.intro {
    min-height: 500px;
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    align-items: center;
    gap: 40px;
    padding: 50px;
    max-width: 1200px;
    margin: 0 auto;
}

.profile-photo {
    width: 180px;
    height: 180px;
    object-fit: cover;
    border-radius: 50%;
    margin: 0 auto;
}

.intro-text {
    text-align: center;
}

.intro-text h1 {
    font-size: 36px;
    margin: 10px 0;
}

.tagline {
    font-weight: bold;
    margin-top: 10px;
}

.introduction {
    max-width: 600px;
    margin: 20px auto;
    line-height: 1.7;
    font-size: 17px;
}

.learn-more {
    display: inline-block;
    margin-top: 20px;
    padding: 12px 25px;
    background-color: #50745d;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

.learn-more:hover {
    background-color: #3d5b48;
}

/* About Me */
.about {
    max-width: 1200px;
    margin: 0 auto;
    padding: 50px 30px;
    text-align: center;
}

.about > p {
    max-width: 800px;
    margin: 20px auto;
    line-height: 1.7;
}

.about-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
    margin-top: 30px;
}

.about-card,
.background {
    padding: 25px;
    border: 1px solid #c5d9cc;
    border-radius: 10px;
    background-color: #ffffff;
    text-align: center;
}

.about-card ul {
    display: inline-block;
    text-align: left;
    line-height: 1.8;
}

.background {
    margin-top: 25px;
}

.about h2,
.about h3 {
    text-align: center;
}

.about p {
    line-height: 1.7;
}

/* Skills */
.skills {
    max-width: 1200px;
    margin: 0 auto;
    padding: 50px 30px;
    text-align: center;
}

.skills-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
    margin-top: 30px;
}

.skill-card {
    padding: 25px;
    border: 1px solid #c5d9cc;
    border-radius: 10px;
    background-color: #ffffff;
    text-align: center;
}

.skill-card h3 {
    margin-top: 0;
}

.skill-card p {
    line-height: 1.7;
}

/* Projects */
.projects {
    max-width: 1200px;
    margin: 0 auto;
    padding: 50px 30px;
    text-align: center;
}

.projects-container {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 25px;
    margin-top: 30px;
}

.project-card {
    padding: 25px;
    border: 1px solid #c5d9cc;
    border-radius: 10px;
    background-color: #ffffff;
    text-align: center;
}

.project-card h3 {
    margin-top: 0;
}

.project-card p {
    line-height: 1.7;
}

.technologies {
    font-size: 14px;
}

.project-link {
    display: inline-block;
    margin-top: 10px;
    padding: 10px 20px;
    background-color: #50745d;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

.project-link:hover {
    background-color: #3d5b48;
}

/* Education and Experience */
.experience {
    max-width: 1200px;
    margin: 0 auto;
    padding: 50px 30px;
    text-align: center;
}

.experience-intro {
    max-width: 800px;
    margin: 20px auto;
    line-height: 1.7;
}

.table-container {
    margin-top: 30px;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    background-color: #ffffff;
}

th,
td {
    border: 1px solid #c5d9cc;
    padding: 15px;
    text-align: left;
    line-height: 1.5;
}

th {
    background-color: #d2e4d8;
}

/* Contact */
.contact {
    max-width: 800px;
    margin: 0 auto;
    padding: 50px 30px;
    text-align: center;
}

.contact-intro {
    line-height: 1.7;
}

.contact-form {
    margin-top: 30px;
    padding: 30px;
    background-color: #ffffff;
    border: 1px solid #c5d9cc;
    border-radius: 10px;
    text-align: left;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #b8c9be;
    border-radius: 5px;
    font-family: Georgia, serif;
    font-size: 15px;
}

.form-group textarea {
    resize: vertical;
}

.send-button {
    padding: 12px 25px;
    border: none;
    border-radius: 5px;
    background-color: #50745d;
    color: white;
    font-family: Georgia, serif;
    font-size: 15px;
    cursor: pointer;
}

.send-button:hover {
    background-color: #3d5b48;
}

/* Footer */
.footer {
    padding: 25px;
    background-color: #ffffff;
    border-top: 2px solid #c5d9cc;
    text-align: center;
}

.footer p {
    margin: 8px 0;
    line-height: 1.5;
}

.portfolio-page h1,
.portfolio-page h2,
.portfolio-page h3 {
    font-weight: bold;
}
.portfolio-page h2 {
    font-size: 1.5rem;
}
.portfolio-page h3 {
    font-size: 1.17rem;
}
.portfolio-page .about-card ul {
    list-style: disc;
    padding-left: 24px;
}
@media (max-width: 768px) {
    .navbar {
        flex-direction: column;
        gap: 16px;
        padding: 20px;
    }
    .nav-links {
        flex-wrap: wrap;
        justify-content: center;
        gap: 12px;
    }
    .intro,
    .about-container,
    .skills-container,
    .projects-container {
        grid-template-columns: 1fr;
    }
    .intro {
        padding: 30px 20px;
    }
}
</style>
