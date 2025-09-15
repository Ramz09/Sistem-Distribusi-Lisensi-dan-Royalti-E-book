@extends('layouts.layoutdashboardpelanggan')

@section('title', 'Baca Ebook')

@section('custom-css')
    {{-- <style>
        .pdf-viewer {
            width: 100%;
            height: 80vh;
            border: none;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            overflow-y: auto;
            background-color: #f8f9fa;
            flex-direction: column;
            padding: 20px;
        }
        .container {
            padding: 0;
            margin: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .header {
            padding: 10px;
            background: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            text-align: center;
            position: sticky;
            top: 0;
            width: 100%;
            z-index: 10;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h2 {
            margin: 0;
        }
        .btn-close {
            padding: 5px 10px;
            background-color: #dc3545;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-close:hover {
            background-color: #c82333;
        }
        canvas {
            margin-bottom: 10px;
            border: 1px solid #ccc;
        }
    </style> --}}
    <style>
        /* Set the background to white for the body and html */
        body, html {
            background-color: white !important;
            height: 100%;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
        }

        /* Style the iframe viewer */
        .ebook-viewer {
            width: 100%;
            height: 748px;
            border: none;
            margin-top: 20px;
            background-color: white;
        }



        /* Disable text selection */
        body {
            user-select: none;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
        }

        footer {
            background-color: #343a40;
            color: #fff;
            padding: 10px 0;
            text-align: center;
            width: 100%;
            border-top: 1px solid #dee2e6;
            position: relative;
        }

        footer h1 {
            font-size: 1.25rem;
            margin: 0;
            font-weight: 700;
        }

        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }

        
    </style>
@endsection

@section('content')
    {{-- <div class="container">
        <div class="header">
            <h2>Baca Ebook: {{ $ebook->judul }}</h2>
            <a href="{{ route('pelanggan.lisensi') }}" class="btn-close">Tutup</a>
        </div>
        <div id="pdf-viewer" class="pdf-viewer"></div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.10.377/pdf.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const url = "{{ $linkEbook }}"; // Use the correct URL from the controller

            // Initialize PDF.js
            const pdfjsLib = window['pdfjs-dist/build/pdf'];
            pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.10.377/pdf.worker.min.js';

            // Load the PDF document
            const loadingTask = pdfjsLib.getDocument(url);
            loadingTask.promise.then(pdf => {
                // Get the total number of pages
                const totalPages = pdf.numPages;

                // Loop through each page and render it
                for (let pageNumber = 1; pageNumber <= totalPages; pageNumber++) {
                    pdf.getPage(pageNumber).then(page => {
                        const scale = 1.5;
                        const viewport = page.getViewport({ scale: scale });

                        // Prepare canvas for each page
                        const canvas = document.createElement('canvas');
                        canvas.width = viewport.width;
                        canvas.height = viewport.height;
                        const context = canvas.getContext('2d');

                        // Append the canvas to the PDF viewer div
                        document.getElementById('pdf-viewer').appendChild(canvas);

                        // Render the page into the canvas
                        const renderContext = {
                            canvasContext: context,
                            viewport: viewport
                        };
                        page.render(renderContext);
                    });
                }
            }).catch(error => {
                console.error("Error loading PDF: ", error);
            });
        });
    </script> --}}
    <div class="container">
        <h1 class="text-center mt-4">{{ $ebook->judul }}</h1>

        <iframe id="ebookIframe" src="{{ $linkEbook }}#toolbar=0" class="ebook-viewer" frameborder="0"></iframe>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Disable right-click across the entire document
            document.addEventListener('contextmenu', function(e) {
                e.preventDefault();
            });

            // Attempt to disable right-click inside the iframe
            const iframe = document.getElementById('ebookIframe');
            iframe.onload = function() {
                try {
                    const iframeDocument = iframe.contentDocument || iframe.contentWindow.document;
                    iframeDocument.addEventListener('contextmenu', function(e) {
                        e.preventDefault();
                    });
                } catch (err) {
                    console.warn('Tidak dapat mengakses dokumen iframe karena kebijakan Same-Origin.');
                }
            };

            // Disable keyboard shortcuts for saving (Ctrl+S or Cmd+S) and print (Ctrl+P or Cmd+P)
            document.addEventListener('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && (e.key === 's' || e.key === 'p')) {
                    e.preventDefault();
                }
            });
        });
    </script>
@endsection
