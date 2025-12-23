function addComment() {
    var comment = document.getElementById("comment").value;

    if (comment == "") {
        alert("Please write a comment");
        return;
    }

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "insert_comment.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onload = function () {
        if (this.status === 200) {
            document.getElementById("comment").value = "";
            loadComments(); // reload comments
        }
    };

    xhr.send("comment=" + encodeURIComponent(comment));

}

function loadComments() {
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "fetch_comment.php", true);

    xhr.onload = function () {
        if (this.status === 200) {
            document.getElementById("commentData").innerHTML = this.responseText;
        }
    };

    xhr.send();
}

/* Load comments when page opens */
window.onload = function () {
    loadComments();
};
