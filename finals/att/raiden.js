
backBtn();
buildHeader();
buildCharacterImg();
buildStory();
buildWeapons();
buildHobby();
buildFooter();

async function backBtn() {
    const getJson = await fetch('raiden.json');
    const data = await getJson.json();

    const btn = document.getElementById('backBtn');
    btn.href = data.backBtn.href;
    btn.textContent = data.backBtn.label;
}

async function buildHeader() {
    const getJson = await fetch('raiden.json');
    const data = await getJson.json();

    const header = document.getElementById('mainHeader');
    header.style.background = `linear-gradient(135deg, ${data.header.gradientFrom}, ${data.header.gradientTo})`;

    header.innerHTML = `
        <h1>${data.header.title}</h1>
        <p>${data.header.subtitle}</p>
    `;
}

async function buildCharacterImg() {
    const getJson = await fetch('raiden.json');
    const data = await getJson.json();

    const img = document.getElementById('characterImg');
    img.src = data.character.imgSrc;
    img.alt = data.character.imgAlt;
}

async function buildStory() {
    const getJson = await fetch('raiden.json');
    const data = await getJson.json();

    const story = data.sections.find(sec => sec.id === 'story');
    const container = document.getElementById('sectionsContainer');

    const section = document.createElement('section');
    section.id = 'story';

    section.innerHTML = `
        <h2>${story.heading}</h2>
        <p>${story.paragraphs[0]}</p>
        <p>${story.paragraphs[1]}</p>
    `;

    container.appendChild(section);
}

async function buildWeapons() {
    const getJson = await fetch('raiden.json');
    const data = await getJson.json();

    const weapons = data.sections.find(sec => sec.id === 'weapons');
    const container = document.getElementById('sectionsContainer');

    const section = document.createElement('section');
    section.id = 'weapons';

    section.innerHTML = `
        <h2>${weapons.heading}</h2>
        <p>${weapons.intro}</p>
        <div class="weapons-grid" id="weaponsGrid"></div>
    `;

    container.appendChild(section);

    const grid = document.getElementById('weaponsGrid');

    weapons.weapons.forEach(weapon => {
        grid.innerHTML += `
            <div class="weapon">
                <h3>${weapon.name}</h3>
                <p>${weapon.description}</p>
            </div>
        `;
    });
}

async function buildHobby() {
    const getJson = await fetch('raiden.json');
    const data = await getJson.json();

    const hobby = data.sections.find(sec => sec.id === 'hobby');
    const container = document.getElementById('sectionsContainer');

    const section = document.createElement('section');
    section.id = 'hobby';

    section.innerHTML = `
        <h2>${hobby.heading}</h2>
        <p>${hobby.paragraphs[0]}</p>
        <p>${hobby.paragraphs[1]}</p>
    `;

    container.appendChild(section);
}

async function buildFooter() {
    const getJson = await fetch('raiden.json');
    const data = await getJson.json();

    const footer = document.getElementById('mainFooter');
    footer.innerHTML = `
        <p>${data.footer.text}</p>
    `;
}
