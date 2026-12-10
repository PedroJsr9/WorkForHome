<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Campus Poll Hub</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<header>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

<div class="container">

<a class="navbar-brand" href="#">Campus Poll Hub</a>

<button
class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#navMenu">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="navMenu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link active" href="#">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#poll">Poll</a>
</li>

</ul>

</div>

</div>

</nav>

</header>

<main class="container mt-5">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="card shadow">

<div class="card-body">

<h2 id="question">
Best Study Place?
</h2>

<form id="pollForm">

<div class="form-check">

<input
class="form-check-input"
type="radio"
name="option"
value="Library"
required>

<label class="form-check-label">
Library
</label>

</div>

<div class="form-check">

<input
class="form-check-input"
type="radio"
name="option"
value="Student Centre">

<label class="form-check-label">
Student Centre
</label>

</div>

<div class="form-check">

<input
class="form-check-input"
type="radio"
name="option"
value="Computer Lab">

<label class="form-check-label">
Computer Lab
</label>

</div>

<div class="form-check">

<input
class="form-check-input"
type="radio"
name="option"
value="Home">

<label class="form-check-label">
Home
</label>

</div>

<button
type="submit"
class="btn btn-primary mt-3">

Vote

</button>

</form>

<div id="message" class="alert alert-success mt-3 d-none"></div>

<hr>

<h4>Live Results</h4>

<div id="results"></div>

</div>

</div>

</div>

</div>

</main>

<footer class="bg-dark text-white text-center p-3 mt-5">

Educational Demonstration Website for LSBU Coursework

</footer>

<script src="js/app.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>