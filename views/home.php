<!DOCTYPE html>
<html lang="bs">
<head>
    <meta charset="UTF-8">
    <title>Students & Courses CRUD</title>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <h2 class="mb-4">Unos kursa</h2>
    <form id="courseForm" class="row g-3 mb-4">
        <input type="hidden" id="courseId">
        <div class="col-md-8">
            <input type="text" id="courseName" class="form-control" placeholder="Naziv kursa">
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary">Sačuvaj kurs</button>
        </div>
    </form>

    <div class="mb-3">
        <input type="text" id="searchCourseInput" class="form-control" placeholder="Pretraži kurseve po nazivu">
    </div>

    <h3>Lista kurseva</h3>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Naziv kursa</th>
                <th>Akcije</th>
            </tr>
        </thead>
        <tbody id="coursesTable"></tbody>
    </table>
    <div class="d-flex justify-content-between my-3">
        <button id="prevCourseBtn" class="btn btn-secondary">Prethodna</button>
        <button id="nextCourseBtn" class="btn btn-secondary">Sljedeća</button>
    </div>

    <hr class="my-5">

    <h2 class="mb-4">Unos studenta</h2>
    <form id="studentForm" class="row g-3 mb-4">
        <input type="hidden" id="studentId">

        <div class="col-md-4">
            <input type="text" id="studentName" class="form-control" placeholder="Ime">
        </div>

        <div class="col-md-4">
            <input type="email" id="studentEmail" class="form-control" placeholder="Email">
        </div>

        <div class="col-md-4">
            <select id="studentCourse" class="form-control">
                <option value="">Odaberite kurs</option>
            </select>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">Sačuvaj studenta</button>
        </div>
    </form>

    <div class="mb-3">
        <input type="text" id="searchStudentInput" class="form-control" placeholder="Pretraži studente po imenu, emailu ili kursu">
    </div>

    <h3>Lista studenata</h3>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Ime</th>
                <th>Email</th>
                <th>Kurs</th>
                <th>Akcije</th>
            </tr>
        </thead>
        <tbody id="studentsTable"></tbody>
    </table>
    <div class="d-flex justify-content-between my-3">
        <button id="prevStudentBtn" class="btn btn-secondary">Prethodna</button>
        <button id="nextStudentBtn" class="btn btn-secondary">Sljedeća</button>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
