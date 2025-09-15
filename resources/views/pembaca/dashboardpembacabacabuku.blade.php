@extends('layouts.layoutdashboardpembaca')

@section('title', 'Baca Ebook')

@section('custom-css')
    <style>
        /* Set the background to white for the body and html */
        html, body {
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


