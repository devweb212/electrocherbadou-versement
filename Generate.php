<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Générateur de Vidéo IA</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 20px; }
        #preview { margin-top: 20px; display: none; }
        img { width: 200px; margin: 10px; }
    </style>
</head>
<body>
    <h2>Générateur de Vidéo avec IA</h2>
    <input type="file" id="imageInput" multiple accept="image/*">
    <input type="text" id="textInput" placeholder="Décris ta vidéo...">
    <button onclick="generateVideo()">Créer Vidéo</button>
    
    <h3>Aperçu :</h3>
    <div id="preview"></div>
    <video id="generatedVideo" controls style="display:none; width: 80%;"></video>

    <script>
        function generateVideo() {
            let images = $("#imageInput")[0].files;
            let textPrompt = $("#textInput").val();
            let formData = new FormData();
            
            for (let i = 0; i < images.length; i++) {
                formData.append("images", images[i]);
            }
            formData.append("prompt", textPrompt);

            $("#preview").html("<p>Génération en cours...</p>").show();

            $.ajax({
                url: "https://api.runwayml.com/v1/generate-video", // Remplace par l'API de ton choix
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    $("#preview").html("Vidéo générée !");
                    $("#generatedVideo").attr("src", response.video_url).show();
                },
                error: function() {
                    $("#preview").html("Erreur lors de la génération.");
                }
            });
        }
    </script>
</body>
</html>
