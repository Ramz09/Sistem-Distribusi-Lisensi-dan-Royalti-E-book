import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap';
import { Modal } from 'bootstrap';

document.addEventListener('DOMContentLoaded', function () {
    var addButton = document.getElementById('addButton');
    var addPublisherModal = new Modal(document.getElementById('addPublisherModal'));
    var addPublisherForm = document.getElementById('addPublisherForm');
    var publisherList = document.getElementById('publisherList');

    addButton.addEventListener('click', function () {
        addPublisherModal.show();
    });

    // addPublisherForm.addEventListener('submit', function (event) {
    //     event.preventDefault();
        
    //     var namaPenerbit = document.getElementById('namaPenerbit').value;
    //     var alamatPenerbit = document.getElementById('alamatPenerbit').value;
    //     var noTeleponPenerbit = document.getElementById('noTeleponPenerbit').value;
    //     var noTeleponPenerbit = document.getElementById('noTeleponPenerbit').value;
    //     var passwordPenerbit = document.getElementById('passwordPenerbit').value;
    //     var newRow = document.createElement('tr');
    //     newRow.innerHTML = `
    //         <td>#</td>
    //         <td>${namaPenerbit}</td>
    //         <td>${alamatPenerbit}</td>
    //         <td>${noTeleponPenerbit}</td>
    //         <td>${passwordPenerbit}</td>
    //             <button class="btn btn-sm btn-primary"><i class="fas fa-pencil-alt"></i></button>
    //             <button class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
    //         </td>
    //     `;
    //     publisherList.appendChild(newRow);

    //     addPublisherModal.hide();
    //     addPublisherForm.reset();
    // });
    
});
