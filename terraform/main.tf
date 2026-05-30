module "networking" {
  source = "./modules/networking"

  project_name                 = var.project_name
  environment                  = var.environment
  vpc_cidr                     = var.vpc_cidr
  public_subnet_az1_cidr       = var.public_subnet_az1_cidr
  public_subnet_az2_cidr       = var.public_subnet_az2_cidr
  private_app_subnet_az1_cidr  = var.private_app_subnet_az1_cidr
  private_app_subnet_az2_cidr  = var.private_app_subnet_az2_cidr
  private_db_subnet_az1_cidr   = var.private_db_subnet_az1_cidr
  private_db_subnet_az2_cidr   = var.private_db_subnet_az2_cidr
}

module "security" {
  source = "./modules/security"

  project_name       = var.project_name
  environment        = var.environment
  vpc_id             = module.networking.vpc_id
  allowed_ssh_cidr   = var.allowed_ssh_cidr
}

module "iam" {
  source = "./modules/iam"

  project_name = var.project_name
  environment  = var.environment
}

module "compute" {
  source = "./modules/compute"

  project_name                = var.project_name
  environment                 = var.environment
  instance_type               = var.instance_type
  key_name                    = var.key_name
  private_app_subnet_ids      = module.networking.private_app_subnet_ids
  app_security_group_id       = module.security.app_security_group_id
  ec2_instance_profile_name   = module.iam.ec2_instance_profile_name
}
