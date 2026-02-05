function addPostForms() {
/*if(document.getElementById("topPostForm") != null)
{
document.getElementById('showTopPostForm').addEventListener('click', function() {
  document.getElementById('showTopPostFormSpan').style.display = 'none';
  document.getElementById('hideTopPostFormSpan').style.display = 'table';
  document.getElementById('topPostForm').style.visibility = 'unset';
  document.getElementById('topPostForm').style.height = 'unset';
});
document.getElementById('hideTopPostForm').addEventListener('click', function() {
  document.getElementById('showTopPostFormSpan').style.display = 'table';
  document.getElementById('hideTopPostFormSpan').style.display = 'none';
  document.getElementById('topPostForm').style.visibility = 'hidden';
  document.getElementById('topPostForm').style.height = '0';
});
}*/
if(document.getElementById("bottomPostForm") != null)
{
document.getElementById('showBottomPostForm').addEventListener('click', function() {
  document.getElementById('showBottomPostFormSpan').style.display = 'none';
  document.getElementById('hideBottomPostFormSpan').style.display = 'table';
  document.getElementById('bottomPostForm').style.visibility = 'unset';
  document.getElementById('bottomPostForm').style.height = 'unset';
});
document.getElementById('hideBottomPostForm').addEventListener('click', function() {
  document.getElementById('showBottomPostFormSpan').style.display = 'table';
  document.getElementById('hideBottomPostFormSpan').style.display = 'none';
  document.getElementById('bottomPostForm').style.visibility = 'hidden';
  document.getElementById('bottomPostForm').style.height = '0';
});
}
}
setTimeout(addPostForms, 100);
//addPostForms();
