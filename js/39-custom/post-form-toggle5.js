function addPostForms() {
document.getElementById('showTopPostForm').addEventListener('click', function() {
  document.getElementById('showTopPostFormSpan').style.display = 'none';
  document.getElementById('hideTopPostFormSpan').style.display = 'table';
  document.getElementById('topPostForm').style.display = 'block';
});
document.getElementById('hideTopPostForm').addEventListener('click', function() {
  document.getElementById('showTopPostFormSpan').style.display = 'table';
  document.getElementById('hideTopPostFormSpan').style.display = 'none';
  document.getElementById('topPostForm').style.display = 'none';
});
}
setTimeout(addPostForms, 100);
//addPostForms();
