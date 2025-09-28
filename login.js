// ==================== DATOS SIMULADOS ====================
// Esto se puede reemplazar con PHP + MySQL
let usuarios = [
    {username: "admin", password: "admin123", role: "admin"},
    {username: "edwinrojas", password: "123456", role: "viewer"}
];

let students = []; // Lista de estudiantes
let grades = [];   // Lista de calificaciones
let subjects = {   // Materias por año y ciclo
    1: {1:["Biología General","Comunicación y Lenguaje","Filosofía","Historia de Nicaragua","Inglés","Matemática Básica"],
        2:["Cálculo I","Educación Ambiental","Electiva Actividad Estudiantil II","Fundamentos de Informática","Inglés Aplicado I","Laboratorio de Lógica de Programación","Lógica de Programación","Ofimática Aplicada"]},
    2: {1:["Cálculo II","Física","Inglés Aplicado II","Laboratorio de Programación Estructurada","Matemática Discreta","Programación Estructurada","Optativa I"],
        2:["Álgebra Lineal","Algoritmos y Estructuras de Datos","Aplicaciones de Estructuras de Datos","Circuitos Lógicos","Inglés Aplicado III","Investigación I","Electiva I"]},
    3: {1:["Actividad Estudiantil III","Arquitectura de Computadores","Diseño de Base de Datos","Infraestructura TIC I","Programación Orientada a Objetos","Sistemas Gestores de BD I"],
        2:["Electiva II","Electiva II"]},
    4: {1:["Infraestructura TIC II","Introducción a Bases de Datos","Investigación II","Programación Visual I","Sistemas Gestores de BD II","Sistemas Operativos","Electiva III"]},
    5: {1:["Administración de Sistemas Operativos","Diseño de Redes","Programación Orientada a la Web I","Programación Visual II","Electiva IV","Electiva IV","Electiva V","Electiva V"]}
};

// ==================== LOGIN ====================
let currentUser = null;

function login() {
    const user = document.getElementById("login-user").value;
    const pass = document.getElementById("login-pass").value;
    const error = document.getElementById("login-error");

    let found = usuarios.find(u => u.username === user && u.password === pass);
    if(found){
        currentUser = found;
        document.getElementById("login-bg").style.display = "none";
        document.getElementById("main-container").style.display = "block";
        populateStudents();
        populateSubjects();
        error.style.display = "none";
        if(currentUser.role === "viewer"){
            disableEditing();
        }
    } else {
        error.style.display = "block";
    }
}

// ==================== FUNCIONES ESTUDIANTES ====================
function addStudent() {
    const name = document.getElementById("student-name").value;
    const age = document.getElementById("student-age").value;
    const year = document.getElementById("student-year").value;
    const cycle = document.getElementById("student-cycle").value;

    if(name && age){
        const id = Date.now();
        students.push({id,name,age,year,cycle});
        populateStudents();
        document.getElementById("student-name").value = "";
        document.getElementById("student-age").value = "";
    } else {
        alert("Completa todos los campos del estudiante");
    }
}

function editStudent(id){
    let s = students.find(st => st.id===id);
    if(s){
        let newName = prompt("Nombre:", s.name);
        let newAge = prompt("Edad:", s.age);
        let newYear = prompt("Año:", s.year);
        let newCycle = prompt("Ciclo:", s.cycle);
        if(newName && newAge && newYear && newCycle){
            s.name = newName;
            s.age = newAge;
            s.year = newYear;
            s.cycle = newCycle;
            populateStudents();
        }
    }
}

function deleteStudent(id){
    if(confirm("¿Deseas eliminar este estudiante?")){
        students = students.filter(st => st.id!==id);
        grades = grades.filter(g => g.studentId!==id);
        populateStudents();
        populateGrades();
    }
}

function populateStudents(){
    const tbody = document.querySelector("#students-table tbody");
    tbody.innerHTML = "";
    const selectStudent = document.getElementById("grade-student");
    selectStudent.innerHTML = "";
    students.forEach(s=>{
        tbody.innerHTML += `<tr>
            <td>${s.name}</td>
            <td>${s.age}</td>
            <td>${s.year}</td>
            <td>${s.cycle}</td>
            <td>
            ${currentUser.role==="admin" ? `<button onclick="editStudent(${s.id})">Editar</button>
            <button onclick="deleteStudent(${s.id})">Borrar</button>`:"Ver"}
            </td>
        </tr>`;
        let option = document.createElement("option");
        option.value = s.id;
        option.text = s.name;
        selectStudent.add(option);
    });
}

// ==================== FUNCIONES CALIFICACIONES ====================
function populateSubjects(){
    const selectSubj = document.getElementById("grade-subject");
    const year = document.getElementById("grade-year").value;
    const cycle = document.getElementById("grade-cycle").value;
    selectSubj.innerHTML = "";
    if(subjects[year] && subjects[year][cycle]){
        subjects[year][cycle].forEach(sub=>{
            let opt = document.createElement("option");
            opt.value = sub;
            opt.text = sub;
            selectSubj.add(opt);
        });
    }
}

// Cambiar materias al cambiar año o ciclo
document.getElementById("grade-year").addEventListener("change", populateSubjects);
document.getElementById("grade-cycle").addEventListener("change", populateSubjects);

function addGrade(){
    const studentId = document.getElementById("grade-student").value;
    const year = document.getElementById("grade-year").value;
    const cycle = document.getElementById("grade-cycle").value;
    const subject = document.getElementById("grade-subject").value;
    const value = document.getElementById("grade-value").value;

    if(studentId && subject && value!==""){
        let existing = grades.find(g=>g.studentId==studentId && g.year==year && g.cycle==cycle && g.subject==subject);
        if(existing){
            existing.value = value; // actualizar
        } else {
            grades.push({studentId,year,cycle,subject,value});
        }
        populateGrades();
        document.getElementById("grade-value").value = "";
    } else {
        alert("Completa todos los campos de calificación");
    }
}

function editGrade(studentId, year, cycle, subject){
    let g = grades.find(gr=>gr.studentId==studentId && gr.year==year && gr.cycle==cycle && gr.subject==subject);
    if(g){
        let newVal = prompt("Nueva Nota:", g.value);
        if(newVal!==""){
            g.value = newVal;
            populateGrades();
        }
    }
}

function deleteGrade(studentId, year, cycle, subject){
    if(confirm("¿Deseas eliminar esta calificación?")){
        grades = grades.filter(gr=>!(gr.studentId==studentId && gr.year==year && gr.cycle==cycle && gr.subject==subject));
        populateGrades();
    }
}

function populateGrades(){
    const tbody = document.querySelector("#grades-table tbody");
    tbody.innerHTML = "";
    grades.forEach(g=>{
        let student = students.find(s=>s.id==g.studentId);
        tbody.innerHTML += `<tr>
            <td>${student?student.name:""}</td>
            <td>${g.year}</td>
            <td>${g.cycle}</td>
            <td>${g.subject}</td>
            <td>${g.value}</td>
            <td>
            ${currentUser.role==="admin" ? `<button onclick="editGrade(${g.studentId},${g.year},${g.cycle},'${g.subject}')">Editar</button>
            <button onclick="deleteGrade(${g.studentId},${g.year},${g.cycle},'${g.subject}')">Borrar</button>`:"Ver"}
            </td>
        </tr>`;
    });
}

// ==================== CONTROL DE PERMISOS ====================
function disableEditing(){
    document.querySelectorAll("button").forEach(btn=>{
        if(btn.innerText!=="Ver"){
            btn.style.display="none";
        }
    });
}