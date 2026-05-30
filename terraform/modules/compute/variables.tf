variable "project_name" { type = string }
variable "environment" { type = string }
variable "instance_type" { type = string }
variable "key_name" { type = string }
variable "private_app_subnet_ids" { type = list(string) }
variable "app_security_group_id" { type = string }
variable "ec2_instance_profile_name" { type = string }
