<?php

require_once 'models/conexion.php';


function allPqr($pdo) {
    $sql = "SELECT * FROM pqr";
    $resultado = $pdo->query($sql);
    return $resultado->fetchAll(PDO::FETCH_ASSOC);

}

function countPqr($pdo) {
    $sql = "SELECT COUNT(*) FROM pqr";
    $resultado = $pdo->query($sql);
    $count = $resultado->fetchColumn();
    return $count;
}

function getSkillsFriend($pdo, $friend_id) {
    $sql = "SELECT * FROM user_skills WHERE user_id = :user_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':user_id' => $friend_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getSkills($pdo) {
    $sql = "SELECT * FROM user_skills WHERE user_id = :user_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':user_id' => $_SESSION['usuario_id']]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function obtenerChatId(PDO $pdo, int $usuario1_id, int $usuario2_id): ?int {
    try {
        $stmt = $pdo->prepare("
            SELECT id FROM chats
            WHERE (user1_id = :user1 AND user2_id = :user2)
               OR (user1_id = :user2 AND user2_id = :user1)
            LIMIT 1
        ");
        $stmt->execute([
            ':user1' => $usuario1_id,
            ':user2' => $usuario2_id
        ]);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        return $resultado ? (int)$resultado['id'] : null;
    } catch (PDOException $e) {
        error_log("Error al obtener chat_id: " . $e->getMessage());
        return null;
    }
}

function estaSiguiendo(PDO $pdo, int $user_id, int $friend_id): bool {
    try {
        $sql = "SELECT COUNT(*) FROM followers WHERE follower_id = :user_id AND following_id = :friend_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':user_id' => $user_id, ':friend_id' => $friend_id]);
        return $stmt->fetchColumn() > 0;
    } catch (PDOException $e) {
        error_log("Error de base de datos en estaSiguiendo: " . $e->getMessage());
        return false;
    }
}

function seguirUsuario(PDO $pdo, int $user_id, int $friend_id): void {
    try {
        $sql = "INSERT INTO followers (follower_id, following_id) VALUES (:user_id, :friend_id)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':user_id' => $user_id, ':friend_id' => $friend_id]);
    } catch (PDOException $e) {
        error_log("Error de base de datos en seguirUsuario: " . $e->getMessage());
        echo "<div class='alert alert-danger'>Error al seguir al usuario.</div>";
    }
}

function dejarDeSeguirUsuario(PDO $pdo, int $user_id, int $friend_id): void {
    try {
        $sql = "DELETE FROM followers WHERE follower_id = :user_id AND following_id = :friend_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':user_id' => $user_id, ':friend_id' => $friend_id]);
    } catch (PDOException $e) {
        error_log("Error de base de datos en dejarDeSeguirUsuario: " . $e->getMessage());
        echo "<div class='alert alert-danger'>Error al dejar de seguir al usuario.</div>";
    }
}

function buscarUsuarios($pdo, $terminoBusqueda) {
    $sql = "SELECT id, nombre, apellido, username, email, location 
            FROM users 
            WHERE nombre LIKE :termino 
               OR apellido LIKE :termino 
               OR username LIKE :termino 
               OR email LIKE :termino 
               OR location LIKE :termino";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'termino' => '%' . $terminoBusqueda . '%'
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getImagen($pdo) {
    try {
        $sql = "SELECT profile_image FROM users WHERE id = :usuario_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'usuario_id' => $_SESSION['usuario_id']
        ]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && !empty($usuario['profile_image'])) {
            return $usuario['profile_image'];
        } else {
            return 'https://res.cloudinary.com/dqd65syro/image/upload/v1743429982/samples/man-portrait.jpg';
        }
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error al cargar la imagen de perfil.</div>";
        return 'https://res.cloudinary.com/dqd65syro/image/upload/v1743429982/samples/man-portrait.jpg';
    }
}

function getPostsPerfil($pdo) {
    try {
        $sql = "SELECT * FROM posts WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'user_id' => $_SESSION['usuario_id']
        ]);
        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($posts) {
            echo "<div class='row g-4'>"; // Grid con espaciado
            foreach ($posts as $post) {
                echo "<div class='col-md-4 col-sm-6'>";
                echo "<div class='post-card aux'>";
                echo "<div class='post-image'>";
                echo "<a href='myposts.php?post_id=" . $post['id'] . "'><img src='{$post['image_url']}' class='img-fluid rounded' alt='Imagen del post'></a>";
                echo "</div>";
                echo "<div class='post-content'>";
                echo "<p class=' mb-0 text-white'>" . date('d/m/Y H:i', strtotime($post['created_at'])) . "</p>";
                echo "</div>";
                echo "</div>";
                echo "</div>";
            }
            echo "</div>";
        } else {
            echo "<p class='text-center text-muted'>No tienes publicaciones aún.</p>";
        }
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error al cargar las publicaciones.</div>";
    }
}

function getPosts($pdo) {
    try {
        $sql = "SELECT posts.*, users.username, users.nombre, users.apellido, users.profile_image
                FROM posts
                INNER JOIN users ON posts.user_id = users.id
                ORDER BY posts.created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error al cargar las publicaciones: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
}

function saveComentario($pdo, $comentario, $post_id) {
    try {
        $post_id = intval($post_id);
        $sql = "INSERT INTO comments (post_id, user_id, content) VALUES (:post_id, :user_id, :content)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':post_id', $post_id);
        $stmt->bindParam(':user_id', $_SESSION['usuario_id']);
        $stmt->bindParam(':content', $comentario);
        $stmt->execute();
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error al guardar el comentario: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
}

function getComments($pdo, $post_id) {
    try {
        $sql = "SELECT comments.*, users.username, users.profile_image
                FROM comments
                INNER JOIN users ON comments.user_id = users.id
                WHERE comments.post_id = :post_id
                ORDER BY comments.created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':post_id', $post_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error al cargar los comentarios: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
}

function saveLike($pdo, $post_id) {
    try {
        $post_id = intval($post_id);
        $user_id = $_SESSION['usuario_id'];

        $sql = "SELECT COUNT(*) FROM likes WHERE user_id = :user_id AND post_id = :post_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':user_id' => $user_id, ':post_id' => $post_id]);

        if ($stmt->fetchColumn() == 0) {
            $sql = "INSERT INTO likes (user_id, post_id) VALUES (:user_id, :post_id)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':user_id' => $user_id, ':post_id' => $post_id]);
            return true;
        } else {
            $sql = "DELETE FROM likes WHERE user_id = :user_id AND post_id = :post_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':user_id' => $user_id, ':post_id' => $post_id]);
            return false;
        }
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error al procesar el like: " . htmlspecialchars($e->getMessage()) . "</div>";
        return null;
    }
}

function hasLiked($pdo, $post_id, $user_id) {
    try {
        $sql = "SELECT COUNT(*) FROM likes WHERE user_id = :user_id AND post_id = :post_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':user_id' => $user_id, ':post_id' => $post_id]);
        return $stmt->fetchColumn() > 0;
    } catch (PDOException $e) {
        return false;
    }
}

function getLikesCount($pdo, $post_id) {
    try {
        $sql = "SELECT COUNT(*) FROM likes WHERE post_id = :post_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':post_id' => $post_id]);
        return $stmt->fetchColumn();
    } catch (PDOException $e) {
        return 0;
    }
}

// Functions specifically for friends.php
function getFriendProfileImage($pdo, $friend_id) {
    try {
        $sql = "SELECT profile_image FROM users WHERE id = :usuario_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'usuario_id' => $friend_id
        ]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && !empty($usuario['profile_image'])) {
            return $usuario['profile_image'];
        } else {
            return 'https://res.cloudinary.com/dqd65syro/image/upload/v1743429982/samples/man-portrait.jpg';
        }
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error al cargar la imagen de perfil.</div>";
        return 'https://res.cloudinary.com/dqd65syro/image/upload/v1743429982/samples/man-portrait.jpg';
    }
}

function getFriendProfileInfo($pdo, $friend_id) {
    try {
        $sql = "SELECT nombre, username FROM users WHERE id = :usuario_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'usuario_id' => $friend_id
        ]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error al cargar la información del perfil.</div>";
        return null;
    }
}

function getFriendPosts($pdo, $friend_id) {
    try {
        $sql = "SELECT * FROM posts WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'user_id' => $friend_id
        ]);
        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($posts) {
            echo "<div class='row g-4'>"; // Grid con espaciado
            foreach ($posts as $post) {
                echo "<div class='col-md-4 col-sm-6'>";
                echo "<div class='post-card aux'>";
                echo "<div class='post-image'>";
                echo "<img src='{$post['image_url']}' class='img-fluid rounded' alt='Imagen del post'>";
                echo "</div>";
                echo "<div class='post-content'>";
                echo "<p class='text-white mb-0'>" . date('d/m/Y H:i', strtotime($post['created_at'])) . "</p>";
                echo "</div>";
                echo "</div>";
                echo "</div>";
            }
            echo "</div>";
        } else {
            echo "<p class='text-center text-muted'>Este usuario no tiene publicaciones aún.</p>";
        }
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error al cargar las publicaciones.</div>";
    }
}

function countUsers($pdo) {
    $sql = "SELECT COUNT(*) FROM users";
    $resultado = $pdo->query($sql);
    $count = $resultado->fetchColumn();
    return $count;
}

function countPosts($pdo) {
    $sql = "SELECT COUNT(*) FROM posts";
    $resultado = $pdo->query($sql);
    $count = $resultado->fetchColumn();
    return $count;
}

function countFollowing($pdo, $user_id) {
    $sql = "SELECT COUNT(*) FROM followers WHERE follower_id = :user_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':user_id' => $user_id]);
    return $stmt->fetchColumn();
}

function countFollowers($pdo, $user_id) {
    $sql = "SELECT COUNT(*) FROM followers WHERE following_id = :user_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':user_id' => $user_id]);
    return $stmt->fetchColumn();
}

function countPostsPerfil($pdo, $user_id) {
    $sql = "SELECT COUNT(*) FROM posts WHERE user_id = :user_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':user_id' => $user_id]);
    return $stmt->fetchColumn();
}