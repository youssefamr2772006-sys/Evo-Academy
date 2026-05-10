function started() {
        var button = document.getElementById('sta');
        button.textContent = "Started";
        button.disabled = true;
        button.style.backgroundColor = "#28a745"; 
        button.style.cursor = "default";
    }
function enroll1() {
    var button = document.getElementById('wd');
    button.textContent = "You Enrolled This Course";
    button.disabled = true;
    button.style.backgroundColor = "#28a745"; 
    button.style.cursor = "default";
    window.open( "course_content.html", "_blank"); 
}
function enroll2() {
    var button = document.getElementById('ds');
    button.textContent = "You Enrolled This Course";
    button.disabled = true;
    button.style.backgroundColor = "#28a745"; 
    button.style.cursor = "default";
    window.open ("course_content.html","_blank"); 
}
function enroll3() {
    var button = document.getElementById('dm');
    button.textContent = "You Enrolled This Course";
    button.disabled = true;
    button.style.backgroundColor = "#28a745"; 
    button.style.cursor = "default";
    window.open ("course_content.html","_blank"); 
}
function enroll4() {
    var button = document.getElementById('mad');
    button.textContent = "You Enrolled This Course";
    button.disabled = true;
    button.style.backgroundColor = "#28a745"; 
    button.style.cursor = "default";
    window.open ("course_content.html","_blank"); 
}
function enroll5() {
    var button = document.getElementById('csf');
    button.textContent = "You Enrolled This Course";
    button.disabled = true;
    button.style.backgroundColor = "#28a745"; 
    button.style.cursor = "default";
    window.open ("course_content.html","_blank"); 
}
function enroll6() {
    var button = document.getElementById('cc');
    button.textContent = "You Enrolled This Course";
    button.disabled = true;
    button.style.backgroundColor = "#28a745"; 
    button.style.cursor = "default";
    window.open ("course_content.html","_blank"); 
}
function enroll7() {
    var button = document.getElementById('dw');
    button.textContent = "You Enrolled This Course";
    button.disabled = true;
    button.style.backgroundColor = "#28a745"; 
    button.style.cursor = "default";
    window.open ("course_content.html","_blank"); 
}
function enroll8() {
    var button = document.getElementById('ai');
    button.textContent = "You Enrolled This Course";
    button.disabled = true;
    button.style.backgroundColor = "#28a745"; 
    button.style.cursor = "default";
    window.open ("course_content.html","_blank"); 
}
function enroll9() {
    var button = document.getElementById('uid');
    button.textContent = "You Enrolled This Course";
    button.disabled = true;
    button.style.backgroundColor = "#28a745"; 
    button.style.cursor = "default";
    window.open ("course_content.html","_blank"); 
}
function enroll0() {
    var button = document.getElementById('bt');
    button.textContent = "You Enrolled This Course";
    button.disabled = true;
    button.style.backgroundColor = "#28a745"; 
    button.style.cursor = "default";
    window.open ("course_content.html","_blank"); 
}
    function goToTop() {
        window.scrollTo({
            top: 0,
            left: 0,
            behavior: 'smooth' 
        });
    }
    document.addEventListener('DOMContentLoaded', (event) => {
        const goToTopButton = document.getElementById('go-to-top');
        const toggleVisibility = () => {
            if (window.scrollY > 200) {
                goToTopButton.style.display = 'flex';
            } else {
                goToTopButton.style.display = 'none';
            }
        };
        toggleVisibility();
        window.addEventListener('scroll', toggleVisibility);
    });


    const display = document.getElementById('display');

/**
@param {string} value - The number or operator to append.
 */
function appendValue(value) {
    display.value += value;
}
function clearDisplay() {
    display.value = '';
}
function calculateResult() {
    try {
        display.value = eval(display.value);
    } catch (e) {
        
        display.value = 'Error';
    }
}
