    <div class="login-form-bg h-100">
    	<div class="container h-100">
    		<div class="row justify-content-center h-100">
    			<div class="col-xl-6">
    				<div class="form-input-content">
    					<div class="card login-form mb-0">
    						<div class="card-body pt-5">
    							<a class="text-center" href="<?= base_url('authentication/')?>"> <h4>EHM</h4></a>
    							<?php if ($this->session->flashdata('success_log_in')): ?>
    								<div id="myAlert" class="alert alert-success alert-dismissible fade show" role="alert">
    									<?php echo $this->session->flashdata('success_log_in'); ?>
    								</div>
    							<?php endif; ?>
    							<?php if ($this->session->flashdata('error_log_in')): ?>
    								<div class="alert alert-danger"><?php echo $this->session->flashdata('error_log_in'); ?></div>
    							<?php endif; ?>
    							<?php if ($this->session->flashdata('info_log_in')): ?>
    								<div class="alert alert-danger"><?php echo $this->session->flashdata('info_log_in'); ?></div>
    							<?php endif; ?>
    							<form class="mt-2 mb-5 login-input" method="post" action="<?= base_url('authentication/login')?>">
    								<div class="form-group">
    									<input type="text" name="username" class="form-control" placeholder="Username" value="<?= $this->session->userdata('fillauto'); ?>">
    								</div>
    								<div class="form-group">
    									<input type="password" name="password" class="form-control" placeholder="Password">
    								</div>
    								<button class="btn login-form__btn submit w-100">Sign In</button>
    							</form>
    						</div>
    					</div>
    				</div>
    			</div>
    		</div>
    	</div>
    </div>