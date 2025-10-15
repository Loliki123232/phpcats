<?php  $page ='text-white';include 'header.php';?>
<?php include 'datda.php'?>
<?php
echo "<div class='row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3'>";
for($i=0;$i<count($images);$i++)
{
echo "
<div class='col'>
          <div class='card shadow-sm'>
            <img src='$images[$i]' class='bd-placeholder-img card-img-top' width='100%' height='225' xmlns='http://www.w3.org/2000/svg' role='img' aria-label='Placeholder: Thumbnail' preserveAspectRatio='xMidYMid slice' focusable='false'><title>Placeholder</title><rect width='100%' height='100%' fill='#55595c'></rect><text x='50%' y='50%' fill='#eceeef' dy='.3em'></text></svg>

            <div class='card-body'>
              <p class='card-text'>$names[$i]</p>
              <div class='d-flex justify-content-between align-items-center'>
                <div class='btn-group'>
                  <button type='button' class='btn btn-sm btn-outline-secondary'>View</button>
                  <button type='button' class='btn btn-sm btn-outline-secondary'>Edit</button>
                </div>
                <small class='text-muted'>9 mins</small>
              </div>
            </div>
          </div>
        </div>
";
}
echo "</div>";
?>
<?php include 'footer.php';?>