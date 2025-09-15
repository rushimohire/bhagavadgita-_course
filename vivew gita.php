<!DOCTYPE html>
<html>
<head>
    <style>
        /* Define styles for the container div */
        .pdf-container {
            width: 100%;
            height: 500px; /* Set the desired height */
            overflow: auto; /* Enable scrolling for large PDFs */
        }

        /* Define styles for the embedded object (PDF) */
        .pdf-object {
            width: 100%;
            height: 100%;
        }
    </style>
</head>
<body>
    <div class="pdf-container">
        <object data="../Assets/Bhagavad-Gita-PDF-In-Hindi (1) (1).pdf" type="application/pdf" class="pdf-object">
            <!-- You can provide a fallback message here if the browser doesn't support PDF embedding -->
        
        </object>
    </div>
</body>
</html>

