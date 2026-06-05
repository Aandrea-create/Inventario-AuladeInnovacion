<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOSTAL EQUI</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        html, body {
            height: 100%;
            margin: 0;
        }
        .container-fluid{
            background:#E3E1DD;
        }

        .container {
            height: 100%;
            display: flex;
        }

        .main {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        #iframe-container {
            height: 1000px; 
            width: 100%;
            overflow: hidden; 
            background:#E3E1DD;
        }

        iframe {
            width: 100%;
            height: 100%; 
            border: none;
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="navbar-content">
            <img src="logo.png" alt="Logo Hostal Mirador" class="logo">
            <h1 class="navbar-title">HOSTAL MIRADOR PISCO</h1>
        </div>
    </nav>

    <div class="container">
        <div class="navigation">
            <ul>
                <li>
                    <a href="#">
                        <div class="user-info">
                            <img src="img/perfil.png" alt="User Avatar" class="user-avatar">
                            <div>
                                <h3 class="user-text">ADMINISTRADOR</h3>
                                <p class="user-text">Andrea Ramírez</p>
                                <p class="user-text">andrea.ramirez666@gmail.com</p>
                            </div>
                        </div>
                    </a>
                </li>

                <li>
                    <a href="#" onclick="loadIframeContent('index.php')">
                        <span class="icon">
                            <ion-icon name="lock-closed-outline"></ion-icon>
                        </span>
                        <span class="title">Administración</span>
                    </a>
                </li>

            </ul>
        </div>

        <div class="main">
            <div class="topbar">
                <div class="toggle">
                    <ion-icon name="menu-outline"></ion-icon>
                </div>

                <div class="search">
                    <label>
                        <input type="text" placeholder="Search here">
                        <ion-icon name="search-outline"></ion-icon>
                    </label>
                </div>

                <div class="user">
                    <img src="assets/imgs/customer01.jpg" alt="">
                </div>
            </div>

            <div id="iframe-container">
                <iframe id="content-iframe" src="" frameborder="0"></iframe>
            </div>
        </div>
    </div>

    <script>
        function loadIframeContent(url) {
            document.getElementById('content-iframe').src = url;
        }
    </script>

    <script src="assets/js/main.js"></script>

    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>

</html>
