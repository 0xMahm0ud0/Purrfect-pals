/* ============================================================
   Purrfect Pals — Front-end JavaScript
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

    // ===========================================================
    // 1) CONDITIONAL FIELDS ON THE ADOPTION FORM
    //    If the user picks "Yes" (or "Rent") we add the .active
    //    class on the sub-field so the CSS reveals it.
    // ===========================================================

    // -- Other pets? Yes -> show "describe your pets" --
    var otherYes = document.getElementById('other_pets_yes');
    var otherNo  = document.getElementById('other_pets_no');
    var petBox   = document.getElementById('pet_details_field');
    if (otherYes && otherNo && petBox) {
        otherYes.addEventListener('change', function () { petBox.classList.add('active');    });
        otherNo .addEventListener('change', function () { petBox.classList.remove('active'); });
    }

    // -- Have children? Yes -> show "children ages" --
    var kidsYes = document.getElementById('children_yes');
    var kidsNo  = document.getElementById('children_no');
    var kidsBox = document.getElementById('children_ages_field');
    if (kidsYes && kidsNo && kidsBox) {
        kidsYes.addEventListener('change', function () { kidsBox.classList.add('active');    });
        kidsNo .addEventListener('change', function () { kidsBox.classList.remove('active'); });
    }

    // -- Own or rent? Rent -> show "landlord info" --
    var ownRadio  = document.getElementById('home_type_own');
    var rentRadio = document.getElementById('home_type_rent');
    var landBox   = document.getElementById('landlord_info_field');
    if (ownRadio && rentRadio && landBox) {
        rentRadio.addEventListener('change', function () { landBox.classList.add('active');    });
        ownRadio .addEventListener('change', function () { landBox.classList.remove('active'); });
    }


    // ===========================================================
    // 2) HIGHLIGHT THE ACTIVE PAGE LINK IN THE NAVBAR
    // ===========================================================
    var page  = window.location.pathname.split('/').pop() || 'index.php';
    var links = document.querySelectorAll('.navbar .nav-link');
    for (var i = 0; i < links.length; i++) {
        if (links[i].getAttribute('href') === page) {
            links[i].classList.add('active');
        }
    }


    // ===========================================================
    // 3) AUTO-HIDE FLASH MESSAGES AFTER 4 SECONDS
    // ===========================================================
    var alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (alertBox) {
        setTimeout(function () { alertBox.remove(); }, 4000);
    });


    // ===========================================================
    // 4) CONFIRM BEFORE SUBMITTING THE ADOPTION FORM
    // ===========================================================
    var form = document.getElementById('adoptionForm');
    if (form) {
        form.addEventListener('submit', function (event) {
            if (!confirm('Submit this adoption application?')) {
                event.preventDefault();
            }
        });
    }

});
