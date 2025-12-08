<?php 
  // Start session and include database FIRST (before any HTML output)
  session_start();
  include('../settings.php');
  include('../includes/database.php');
  include('../helpers.php'); 

  if(!isset($_SESSION['is_loggedin'])) {
    header('Location: login.php');
    exit;
  }

  // Get user data for admin check
  $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
  $stmt->execute([$_SESSION['id']]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  // Check if user exists and is admin
  if(!$user || $user['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
  }

  // Handle DELETE action BEFORE any HTML output
  if(isset($_GET['action']) && ($_GET['action'] === 'delete')) {
    $id = $_GET['id'];
    $dsql = "DELETE FROM `posts` WHERE `id` = ?";
    $dstm = $pdo->prepare($dsql);
    if($dstm->execute([$id])) {
      header('Location: dashboard.php');
      exit;
    }
  }

  // Handle NEW POST BEFORE any HTML output
  if(isset($_POST['newpost_btn'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $post_categories = isset($_POST['category']) ? $_POST['category'] : [];
    $media = $_FILES['media'];

    $sql = "INSERT INTO `posts` (`user_id`, `title`, `content`) VALUES (?, ?, ?)";
    $stm = $pdo->prepare($sql);

    if($stm->execute([$_SESSION['id'], $title, $content])) {
      $post_id = $pdo->lastInsertId();

      if(isset($media['name']) && strlen($media['name'][0]) > 0) {
        for($i = 0; $i < count($media['name']); $i++) {
          $filename = time().'_'.$media['name'][$i];
          $type = setEnumType($media['type'][$i]);
          move_uploaded_file($media['tmp_name'][$i], '../post_images/'.$filename);
          $msql = "INSERT INTO `media` (`post_id`, `type`, `name`) VALUES (?, ?, ?)";
          $mstm = $pdo->prepare($msql);
          $mstm->execute([$post_id, $type, $filename]); 
        }
      }
      
      if(count($post_categories) > 0) {
        foreach($post_categories as $category) {
          $csql = "INSERT IGNORE INTO `category_post` (`category_id`, `post_id`) VALUES (?, ?)";
          $cstm = $pdo->prepare($csql);
          $cstm->execute([$category, $post_id]);
        }
      }
      
      header('Location: dashboard.php');
      exit;
    }
  }

  // Handle UPDATE POST BEFORE any HTML output
  if(isset($_POST['update_btn'])) {
    $post_id = $_POST['post_id'];
    $title = $_POST['title'];
    $content = $_POST['content'];
    $post_categories = isset($_POST['category']) ? $_POST['category'] : [];
    $media = $_FILES['media'];

    $sql = "UPDATE `posts` SET `title` = ?, `content` = ? WHERE `id` = ?";
    $stm = $pdo->prepare($sql);

    if($stm->execute([$title, $content, $post_id])) {
      if(isset($media['name']) && strlen($media['name'][0]) > 0) {
        for($i = 0; $i < count($media['name']); $i++) {
          $filename = time().'_'.$media['name'][$i];
          $type = setEnumType($media['type'][$i]);
          move_uploaded_file($media['tmp_name'][$i], '../post_images/'.$filename);
          $msql = "INSERT INTO `media` (`post_id`, `type`, `name`) VALUES (?, ?, ?)";
          $mstm = $pdo->prepare($msql);
          $mstm->execute([$post_id, $type, $filename]);
        }
      }

      if(count($post_categories) > 0) {
        foreach($post_categories as $category) {
          $csql = "INSERT IGNORE INTO `category_post` (`category_id`, `post_id`) VALUES (?, ?)";
          $cstm = $pdo->prepare($csql);
          $cstm->execute([$category, $post_id]);
        }
      }

      header('Location: dashboard.php');
      exit;
    }
  }

  // NOW include header (which outputs HTML)
  include('../includes/header.php');

  // Fetch posts for display
  $posts = [];
  $sql = "SELECT * FROM `posts` WHERE `user_id` = ?";
  $stm = $pdo->prepare($sql);
  $stm->execute([$_SESSION['id']]);

  while($post = $stm->fetch()) {
    $posts[] = $post;
  }

  // Fetch categories
  $categories = [];
  $categories_sql = "SELECT * FROM `categories`";
  $categories_stm = $pdo->query($categories_sql);
      
  while($category = $categories_stm->fetch()) {
    $categories[] = $category;
  }
?>

<section class="dashboard">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h3>Postimet</h3>
            <?php if($user['role'] == 'admin'): ?>
            <button type="button"   class="btn btn-custom mt-auto" data-bs-toggle="modal" data-bs-target="#newPostModal">
                <i class="bi bi-plus-circle"></i> Postim i ri
            </button>
            <?php endif; ?>
        </div>
        <div class="mt-4">
            <?php if(count($posts) > 0): ?>
            <table class="table table-bordergb(255, 0, 0);">
                <thead>
                    <tr style="color: rgb(255, 0, 0);">
                        <th>Numri</th>
                        <th>Titulli</th>
                        <th>Shikueshmeria</th>
                        <th>E krijuar me:</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                      <?php foreach($posts as $post): ?>
                        <tr>
                          <td><?= $post['id'] ?></td>
                          <td><?= $post['title'] ?></td>
                          <td><?= $post['views'] ?></td>
                          <td><?= $post['created_at'] ?></td>
                          <td>
                              <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#updatePostModal<?= $post['id'] ?>">
                                  <i class="bi bi-pencil-square"></i>
                              </button>
                             
                              <div class="modal fade" id="updatePostModal<?= $post['id'] ?>" tabindex="-1" aria-labelledby="updatePostModal<?= $post['id'] ?>Label" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                  <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                      <h1 class="modal-title fs-5" id="updatePostModal<?= $post['id'] ?>Label">
                                          <i class="bi bi-pencil-square me-2"></i>Përditëso postimin
                                      </h1>
                                      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="dashboard.php" method="POST" enctype="multipart/form-data">
                                      <div class="modal-body">
                                        <div class="form-group mb-3">
                                            <label for="title<?= $post['id'] ?>" class="form-label fw-bold text-primary">Titulli</label>
                                            <input type="text" name="title" id="title<?= $post['id'] ?>" value="<?= $post['title'] ?>" class="form-control" required />
                                        </div>
                                        <div class="form-group mb-3">
                                            <label for="category<?= $post['id'] ?>" class="form-label fw-bold text-primary">Kategoria</label>
                                            <select name="category[]" multiple id="category<?= $post['id'] ?>" class="form-control" style="height: 100px;">
                                              <?php if(count($categories) > 0): ?>
                                                <?php foreach($categories as $cat): ?>
                                                  <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                                                <?php endforeach; ?>
                                              <?php endif; ?>
                                            </select>
                                            <small class="text-muted">Mbaj CTRL për të zgjedhur disa kategori</small>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="form-label fw-bold text-primary">Përshkrimi</label>
                                            <textarea name="content" class="editor"><?= $post['content'] ?></textarea>
                                        </div>
                                        <div class="form-group my-3">
                                            <label for="media<?= $post['id'] ?>" class="form-label fw-bold text-primary">
                                                <i class="bi bi-images me-1"></i> Shto foto të reja (opsionale)
                                            </label>
                                            <input type="file" multiple name="media[]" id="media<?= $post['id'] ?>" class="form-control" accept="image/*" />
                                            <small class="text-muted">
                                                <i class="bi bi-info-circle me-1"></i> 
                                                Mbaj CTRL për të zgjedhur disa foto njëkohësisht
                                            </small>
                                        </div>
                                      </div>
                                      <div class="modal-footer">  
                                        <input type="hidden" name="post_id" value="<?= $post['id'] ?>" />
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                            <i class="bi bi-x-circle me-1"></i> Anulo
                                        </button>
                                        <button type="submit" name="update_btn" class="btn btn-primary">
                                            <i class="bi bi-check-circle me-1"></i> Ruaj ndryshimet
                                        </button>
                                      </div>
                                    </form>
                                  </div>
                                </div>
                              </div>
                              <a href="?action=delete&id=<?= $post['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">
                                  <i class="bi bi-trash"></i>
                              </a>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
              <?php if($user['role'] == 'admin'): ?>
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                  0 postime
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
              <?php else: ?>
                <?php
                  $cstm = $pdo->prepare("SELECT count(*) AS 'total_comments' FROM `comments` WHERE `comments`.`user_id` = ?");
                  $cstm->execute([$_SESSION['id']]);
                  $r = $cstm->fetch(PDO::FETCH_ASSOC);
                  $tc = $r['total_comments'];
                ?>
                <p>You have leave <?= $tc ?> comment(s) on the platform.</p>
              <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</section>


<?php if($user['role'] == 'admin'): ?>
<div class="modal fade" id="newPostModal" tabindex="-1" aria-labelledby="newPostModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h1 class="modal-title fs-5" id="newPostModalLabel"><i class="bi bi-plus-circle me-2"></i>Postim i ri</h1>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="dashboard.php" method="post" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="form-group mb-3">
              <label for="title" class="form-label fw-bold text-danger">Titulli</label>
              <input type="text" name="title" id="title" class="form-control" maxlength="100" required />
          </div>
          <div class="form-group mb-3">
              <label for="category" class="form-label fw-bold text-danger">Kategoria</label>
              <select name="category[]" multiple id="category" class="form-control" style="height: 100px;">
                  <?php if(count($categories) > 0): ?>
                      <?php foreach($categories as $cat): ?>
                          <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                      <?php endforeach; ?>
                  <?php endif; ?>
              </select>
              <small class="text-muted">Mbaj CTRL për të zgjedhur disa kategori</small>
          </div>
          <div class="form-group mb-3">
              <label for="content" class="form-label fw-bold text-danger">Përshkrimi</label>
              <textarea name="content" id="content" class="editor form-control" rows="5"></textarea>
          </div>
          <div class="form-group my-3">
              <label for="media" class="form-label fw-bold text-danger">
                  <i class="bi bi-images me-1"></i> Fotografitë (2-3 foto)
              </label>
              <input type="file" multiple name="media[]" id="media" class="form-control" accept="image/*" />
              <small class="text-muted">
                  <i class="bi bi-info-circle me-1"></i> 
                  Mbaj CTRL (ose CMD në Mac) dhe kliko për të zgjedhur 2-3 foto njëkohësisht
              </small>
              <div id="imagePreview" class="mt-3 d-flex flex-wrap gap-2"></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
              <i class="bi bi-x-circle me-1"></i> Anulo
          </button>
          <button name="newpost_btn" type="submit" class="btn btn-danger">
              <i class="bi bi-check-circle me-1"></i> Perfundo
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
// Image preview functionality
document.getElementById('media').addEventListener('change', function(e) {
    const preview = document.getElementById('imagePreview');
    preview.innerHTML = '';
    
    const files = e.target.files;
    if(files.length > 5) {
        alert('Maksimum 5 foto të lejuara!');
        this.value = '';
        return;
    }
    
    for(let i = 0; i < files.length; i++) {
        const file = files[i];
        if(file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.cssText = 'width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 2px solid #ea0a0a;';
                preview.appendChild(img);
            }
            reader.readAsDataURL(file);
        }
    }
});
</script>
<?php endif; ?>

<script src="https://cdn.ckeditor.com/ckeditor5/41.2.0/classic/ckeditor.js"></script>
<script>
    document.querySelectorAll('.editor').forEach(textarea => ClassicEditor.create(textarea))
</script>
<?php include('../includes/footer.php'); ?>