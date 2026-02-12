<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin PD</title>

    <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">
<div id="wrapper">

<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="admin.php">
        <div class="sidebar-brand-text">ADMIN</div>
    </a>

    <li class="nav-item">
        <a class="nav-link" href="admin.php">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="admin.php?c=produk">
            <i class="fas fa-box"></i>
            <span>Produk</span>
        </a>
    </li>

    <a href="index.php?c=auth&a=logout" class="btn btn-sm btn-danger">Logout</a>
</ul>

<div id="content-wrapper" class="d-flex flex-column">
<div id="content">
