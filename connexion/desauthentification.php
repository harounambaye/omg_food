<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chargement</title>

</head>
<body>

    <h1>A très bientôt</h1>
    
    <div class="loader">
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
    </div>

    <script>
        // Redirection après 2 secondes
        setTimeout(() => {
                window.location.href = "deconnexion.php";
        }, 2000);
    </script>

</body>
</html>

<style>
        body 
        {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            flex-direction: column;
            margin: 0;
            background-color: #f4f4f9;
        }

        .loader {
            width: 80px;
            height: 80px;
            position: relative;
            margin-bottom: 20px;
        }

        .loader div {
            transform-origin: 40px 40px;
            animation: rotate 1.2s linear infinite;
        }

        .loader div:after {
            content: " ";
            display: block;
            position: absolute;
            top: 3px;
            left: 37px;
            width: 6px;
            height: 18px;
            border-radius: 20%;
            background: #2c3e50;
        }

        .loader div:nth-child(1) { transform: rotate(0deg); animation-delay: -1.1s; }
        .loader div:nth-child(2) { transform: rotate(30deg); animation-delay: -1s; }
        .loader div:nth-child(3) { transform: rotate(60deg); animation-delay: -0.9s; }
        .loader div:nth-child(4) { transform: rotate(90deg); animation-delay: -0.8s; }
        .loader div:nth-child(5) { transform: rotate(120deg); animation-delay: -0.7s; }
        .loader div:nth-child(6) { transform: rotate(150deg); animation-delay: -0.6s; }
        .loader div:nth-child(7) { transform: rotate(180deg); animation-delay: -0.5s; }
        .loader div:nth-child(8) { transform: rotate(210deg); animation-delay: -0.4s; }
        .loader div:nth-child(9) { transform: rotate(240deg); animation-delay: -0.3s; }
        .loader div:nth-child(10) { transform: rotate(270deg); animation-delay: -0.2s; }
        .loader div:nth-child(11) { transform: rotate(300deg); animation-delay: -0.1s; }
        .loader div:nth-child(12) { transform: rotate(330deg); animation-delay: 0s; }

        @keyframes rotate {
            0% { opacity: 1; }
            100% { opacity: 0; }
        }

        h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 2.5rem;
            font-weight: 600;
            color: #2c3e50;
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
