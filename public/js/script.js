var currentCoursePage = 1;
var currentStudentPage = 1;
var rowsPerPage = 5;

document.addEventListener("DOMContentLoaded",function(){
        loadCourses();
loadStudents();
loadCourseOptions();
})


function loadCourses() {
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "../models/course/read.php?page=" + currentCoursePage, true);
    xhr.onload = function () {
        document.getElementById("coursesTable").innerHTML = xhr.responseText;
        loadCourseOptions(); 
    };
    xhr.send();
}

document.getElementById("courseForm").addEventListener("submit", function (e) {
    e.preventDefault();
    var name = document.getElementById("courseName").value.trim();
    if (name === "") { alert("Naziv kursa je obavezan!"); return; }

    var id = document.getElementById("courseId").value;
    var data = "name=" + encodeURIComponent(name);
    var url = "../models/course/create.php";
    if (id !== "") { data += "&id=" + encodeURIComponent(id); url = "../models/course/update.php"; }

    var xhr = new XMLHttpRequest();
    xhr.open("POST", url, true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onload = function () {
        document.getElementById("courseForm").reset();
        document.getElementById("courseId").value = "";
        loadCourses();
    };
    xhr.send(data);
});

function editCourse(id, name) {
    document.getElementById("courseId").value = id;
    document.getElementById("courseName").value = name;
}

function deleteCourse(id) {
    Swal.fire({
        title: 'Jeste li sigurni?',
        text: "Ova akcija se ne može poništiti!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Da, obriši!',
        cancelButtonText: 'Odustani'
    }).then((result) => {
        if (result.isConfirmed) {
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "../models/course/delete.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onload = function () { loadCourses(); Swal.fire('Obrisano!', 'Kurs je obrisan.', 'success'); };
            xhr.send("id=" + id);
        }
    });
}

document.getElementById("searchCourseInput").addEventListener("keyup", function() {
    var filter = this.value.toLowerCase();
    var rows = document.querySelectorAll("#coursesTable tr");
    rows.forEach(function(row) {
        var name = row.cells[1].innerText.toLowerCase();
        row.style.display = name.includes(filter) ? "" : "none";
    });
});

document.getElementById("prevCourseBtn").addEventListener("click", function() { if(currentCoursePage>1){ currentCoursePage--; loadCourses(); } });
document.getElementById("nextCourseBtn").addEventListener("click", function() { currentCoursePage++; loadCourses(); });

function loadStudents() {
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "../models/student/read.php?page=" + currentStudentPage, true);
    xhr.onload = function () { document.getElementById("studentsTable").innerHTML = xhr.responseText; };
    xhr.send();
}

document.getElementById("studentForm").addEventListener("submit", function(e){
    e.preventDefault();
    var name = document.getElementById("studentName").value.trim();
    var email = document.getElementById("studentEmail").value.trim();
    var course_id = document.getElementById("studentCourse").value;

    if(name === "" || email === "" || course_id === "") { alert("Sva polja su obavezna!"); return; }
    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if(!emailRegex.test(email)) { alert("Email nije validan!"); return; }

    var id = document.getElementById("studentId").value;
    var data = "name="+encodeURIComponent(name)+"&email="+encodeURIComponent(email)+"&course_id="+encodeURIComponent(course_id);
    var url = "../models/student/create.php";
    if(id!==""){ data += "&id="+encodeURIComponent(id); url="../models/student/update.php"; }

    var xhr = new XMLHttpRequest();
    xhr.open("POST", url, true);
    xhr.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
    xhr.onload = function(){
        document.getElementById("studentForm").reset();
        document.getElementById("studentId").value="";
        loadStudents();
    };
    xhr.send(data);
});

function editStudent(id, name, email, course_id){
    document.getElementById("studentId").value=id;
    document.getElementById("studentName").value=name;
    document.getElementById("studentEmail").value=email;
    document.getElementById("studentCourse").value=course_id;
}

function deleteStudent(id){
    Swal.fire({
        title:'Jeste li sigurni?',
        text:'Ova akcija se ne može poništiti!',
        icon:'warning',
        showCancelButton:true,
        confirmButtonColor:'#d33',
        cancelButtonColor:'#3085d6',
        confirmButtonText:'Da, obriši!',
        cancelButtonText:'Odustani'
    }).then((result)=>{
        if(result.isConfirmed){
            var xhr=new XMLHttpRequest();
            xhr.open("POST","../models/student/delete.php",true);
            xhr.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
            xhr.onload=function(){ loadStudents(); Swal.fire('Obrisano!','Student je obrisan.','success'); };
            xhr.send("id="+id);
        }
    });
}

document.getElementById("searchStudentInput").addEventListener("keyup", function(){
    var filter = this.value.toLowerCase();
    var rows = document.querySelectorAll("#studentsTable tr");
    rows.forEach(function(row){
        var name = row.cells[1].innerText.toLowerCase();
        var email = row.cells[2].innerText.toLowerCase();
        var course = row.cells[3].innerText.toLowerCase();
        row.style.display = (name.includes(filter) || email.includes(filter) || course.includes(filter)) ? "" : "none";
    });
});

document.getElementById("prevStudentBtn").addEventListener("click", function(){ if(currentStudentPage>1){ currentStudentPage--; loadStudents(); } });
document.getElementById("nextStudentBtn").addEventListener("click", function(){ currentStudentPage++; loadStudents(); });

function loadCourseOptions() {
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "../models/course/get_courses.php", true);

    xhr.onload = function() {
        var courses = JSON.parse(xhr.responseText);

        var options = "<option value=''>Odaberite kurs</option>";

        courses.forEach(function(course) {
            options += "<option value='" + course.id + "'>" + course.name + "</option>";
        });

        document.getElementById("studentCourse").innerHTML = options;
    };

    xhr.send();
}