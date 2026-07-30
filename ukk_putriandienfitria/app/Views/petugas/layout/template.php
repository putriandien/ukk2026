<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SIPERAL</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="bg-gray-100">
    <?= $this->include('petugas/layout/sidebar') ?>

    <div>
        <main class="lg:ml-64 mt-16 lg:mt-0 p-4 lg:p-8">
            <?= $this->renderSection('content') ?>
        </main>
    </div>


</body>
</html>
