<html lang="en">
<div class="row">
	<div class="col-md-8">
		<div class="profile">
			<h1 class="page-header"><?= htmlspecialchars($this->user->username, ENT_QUOTES, 'UTF-8') ?></h1>
			<div class="row">
				<div class="col-md-4">
					<img src="<?= htmlspecialchars($this->user->photo, ENT_QUOTES, 'UTF-8') ?>" class="img-thumbnail" alt="">
				</div>
				<div class="col-md-8">
					<ul>
						<li><strong>Username: </strong><?= htmlspecialchars($this->user->username, ENT_QUOTES, 'UTF-8') ?></li>
						<li><strong>Email: </strong><?= htmlspecialchars($this->user->email, ENT_QUOTES, 'UTF-8') ?></li>
						<?php
						if ($this->session->user->id === $this->user->id) {
							?>
							<li>
								<form class="form-inline" method="post" action="index.php">
									<div class="form-group">
										<label for="photo"><strong>Photo Link: </strong></label>
										<input type="text" class="form-control" id="photo" name="photo" placeholder="Photo Link"
										       value="<?= htmlspecialchars($this->user->photo_link, ENT_QUOTES, 'UTF-8') ?>">
									</div>
									<button type="submit" class="btn btn-default">Set</button>
								</form>
							</li>
							<?php
						}
						?>
					</ul>
				</div>
			</div>
			<br><br>
			<div class="row">
				<div class="col-md-12">
					<?php
					if (isset($this->vars["panel_posts"])) {
						include_once $this->panel_posts;
					}
					?>
				</div>
			</div>
		</div>
	</div>
	<div class="col-md-4">
		<?php
		if (isset($this->vars["panel_invitations"])) {
			include_once $this->panel_invitations;
		}
		if (isset($this->vars["panel_friends"])) {
			include_once $this->panel_friends;
		}
		?>
	</div>
</div>