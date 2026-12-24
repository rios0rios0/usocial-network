<div class="posts">
	<?php
	foreach ($this->posts as $post) {
		// only what the page shows: the rest of a user's record never leaves the server
		$content = array(
			"text" => $post->html_text,
			"photo" => $post->photo,
			"user" => array("url" => $post->user->url, "photo" => $post->user->photo, "username" => $post->user->username),
			"comments" => array_map(function ($comment) {
				return array(
					"html_text" => $comment->html_text,
					"user" => array("url" => $comment->user->url, "photo" => $comment->user->photo)
				);
			}, $post->comments)
		);
		?>
		<post id="<?= $post->id ?>"
		      content="<?= htmlspecialchars(json_encode($content, JSON_INVALID_UTF8_SUBSTITUTE), ENT_QUOTES, 'UTF-8') ?>"
		      created="<?= date("d/m/Y", strtotime($post->created)) ?>"
		      liked="<?= $post->liked ?>"
		      n-likes="<?= intval($post->n_likes) ?>"
		      n-comments="<?= intval($post->n_comments) ?>"
		      v-bind:can-like="<?= intval($post->user->id !== $this->session->user->id) ?>"
		      v-bind:can-delete="<?= intval($post->user->id === $this->session->user->id) ?>"></post>
		<?php
	}
	?>
	<script src="<?= RoutesManagement::base_url() ?>resources/scripts/controllers/post/component.js"></script>
</div>