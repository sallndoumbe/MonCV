// MISE À JOUR PREVIEW GLOBALE
document.addEventListener("input", updatePreview);

function updatePreview() {

    // -------- INFOS GÉNÉRALES --------
    document.getElementById("p_nom").textContent =
        document.querySelector('[name="prenom"]').value + " " +
        document.querySelector('[name="nom"]').value;

    document.getElementById("p_titre").textContent =
        document.querySelector('[name="titre"]').value;

    document.getElementById("p_email").textContent =
        document.querySelector('[name="email"]').value;

    document.getElementById("p_tel").textContent =
        document.querySelector('[name="telephone"]').value;

    document.getElementById("p_resume").textContent =
        document.querySelector('[name="resume"]').value;

    // -------- COMPÉTENCES --------
    const skillsList = document.getElementById("p_skills");
    skillsList.innerHTML = "";

    document.querySelectorAll('[name="skill_name[]"]').forEach((skill, i) => {
        const level = document.querySelectorAll('[name="skill_level[]"]')[i];
        if (skill.value !== "") {
            skillsList.innerHTML += `<li>${skill.value} (${level.value})</li>`;
        }
    });

        // -------- RESEAUX SOCIAUX --------
    const socialsDiv = document.getElementById("p_socials");
    if (socialsDiv) socialsDiv.innerHTML = "";
    document.querySelectorAll('[name="social_name[]"]').forEach((s, i) => {
        const link = document.querySelectorAll('[name="social_link[]"]')[i];
        if(s.value && link.value){
            socialsDiv.innerHTML += `<p>${s.value}: <a href="${link.value}" target="_blank">${link.value}</a></p>`;
        }
    });

    // -------- LANGAGES --------
    const languagesDiv = document.getElementById("p_languages");
    if (languagesDiv) languagesDiv.innerHTML = "";
    document.querySelectorAll('[name="language_name[]"]').forEach((l, i) => {
        const level = document.querySelectorAll('[name="language_level[]"]')[i];
        if(l.value){
            languagesDiv.innerHTML += `<p>${l.value} (${level.value})</p>`;
        }
    });
    

    // -------- EXPÉRIENCES --------
    const expDiv = document.getElementById("p_experiences");
    expDiv.innerHTML = "";

    document.querySelectorAll('[name="experience_poste[]"]').forEach((poste, i) => {
        if (poste.value !== "") {
            expDiv.innerHTML += `
                <p>
                    <strong>${poste.value}</strong> –
                    ${document.querySelectorAll('[name="experience_entreprise[]"]')[i].value}<br>
                    ${document.querySelectorAll('[name="experience_debut[]"]')[i].value}
                    -
                    ${document.querySelectorAll('[name="experience_fin[]"]')[i].value}<br>
                    ${document.querySelectorAll('[name="experience_mission[]"]')[i].value}
                </p>
            `;
        }
    });

    // -------- FORMATIONS --------
    const formDiv = document.getElementById("p_formations");
    formDiv.innerHTML = "";

    document.querySelectorAll('[name="formation_diplome[]"]').forEach((dip, i) => {
        if (dip.value !== "") {
            formDiv.innerHTML += `
                <p>
                    <strong>${dip.value}</strong> –
                    ${document.querySelectorAll('[name="formation_ecole[]"]')[i].value}<br>
                    ${document.querySelectorAll('[name="formation_debut[]"]')[i].value}
                    -
                    ${document.querySelectorAll('[name="formation_fin[]"]')[i].value}
                </p>
            `;
        }
    });
}

// AJOUT / SUPPRESSION CHAMPS
function addExperience() {
    document.getElementById("experiences").insertAdjacentHTML("beforeend", `
        <div class="border p-2 mb-2">
            <input class="form-control mb-1" name="experience_poste[]" placeholder="Poste">
            <input class="form-control mb-1" name="experience_entreprise[]" placeholder="Entreprise">
            <input class="form-control mb-1" name="experience_debut[]" placeholder="Date début">
            <input class="form-control mb-1" name="experience_fin[]" placeholder="Date fin">
            <textarea class="form-control mb-1" name="experience_mission[]" placeholder="Missions"></textarea>
            <button type="button" class="btn btn-danger btn-sm" onclick="this.parentElement.remove(); updatePreview();">
                Supprimer
            </button>
        </div>
    `);
}

function addFormation() {
    document.getElementById("formations").insertAdjacentHTML("beforeend", `
        <div class="border p-2 mb-2">
            <input class="form-control mb-1" name="formation_diplome[]" placeholder="Diplôme">
            <input class="form-control mb-1" name="formation_ecole[]" placeholder="École">
            <input class="form-control mb-1" name="formation_debut[]" placeholder="Date début">
            <input class="form-control mb-1" name="formation_fin[]" placeholder="Date fin">
            <button type="button" class="btn btn-danger btn-sm" onclick="this.parentElement.remove(); updatePreview();">
                Supprimer
            </button>
        </div>
    `);
}

function addSkill() {
    document.getElementById("skills").insertAdjacentHTML("beforeend", `
        <div class="d-flex gap-2 mb-2">
            <input class="form-control" name="skill_name[]" placeholder="Compétence">
            <select class="form-control" name="skill_level[]">
                <option>Débutant</option>
                <option>Intermédiaire</option>
                <option>Expert</option>
            </select>
            <button type="button" class="btn btn-danger btn-sm" onclick="this.parentElement.remove(); updatePreview();">
                X
            </button>
        </div>
    `);
}
function addSocial() {
    document.getElementById("socials").insertAdjacentHTML("beforeend", `
        <div class="d-flex gap-2 mb-2">
            <input class="form-control" name="social_name[]" placeholder="Réseau (GitHub, LinkedIn)">
            <input class="form-control" name="social_link[]" placeholder="Lien complet">
            <button type="button" class="btn btn-danger btn-sm" onclick="this.parentElement.remove(); updatePreview();">X</button>
        </div>
    `);
}

function addLanguage() {
    document.getElementById("languages").insertAdjacentHTML("beforeend", `
        <div class="d-flex gap-2 mb-2">
            <input class="form-control" name="language_name[]" placeholder="Langage / Tech">
            <select class="form-control" name="language_level[]">
                <option>Débutant</option>
                <option>Intermédiaire</option>
                <option>Expert</option>
            </select>
            <button type="button" class="btn btn-danger btn-sm" onclick="this.parentElement.remove(); updatePreview();">X</button>
        </div>
    `);
}


// ENVOI PDF
function submitPDF() {
    const cv = document.getElementById("cv-preview");
    const hidden = document.getElementById("cv_html");

    // COPIE LE HTML DE LA PREVIEW
    hidden.value = cv.innerHTML;

    // ENVOI DU FORMULAIRE
    document.getElementById("cvForm").submit();
}
