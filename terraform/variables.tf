variable "aws_region" {
  description = "AWS region untuk deployment."
  type        = string
  default     = "ap-southeast-1"
}

variable "project_name" {
  description = "Nama project untuk tag resource."
  type        = string
  default     = "cloudpress"
}

variable "environment" {
  description = "Environment deployment."
  type        = string
  default     = "dev"
}

variable "vpc_cidr" {
  description = "CIDR block untuk VPC."
  type        = string
  default     = "10.0.0.0/16"
}

variable "public_subnet_az1_cidr" {
  type    = string
  default = "10.0.1.0/24"
}

variable "public_subnet_az2_cidr" {
  type    = string
  default = "10.0.2.0/24"
}

variable "private_app_subnet_az1_cidr" {
  type    = string
  default = "10.0.11.0/24"
}

variable "private_app_subnet_az2_cidr" {
  type    = string
  default = "10.0.12.0/24"
}

variable "private_db_subnet_az1_cidr" {
  type    = string
  default = "10.0.21.0/24"
}

variable "private_db_subnet_az2_cidr" {
  type    = string
  default = "10.0.22.0/24"
}

variable "allowed_ssh_cidr" {
  description = "IP publik kamu untuk SSH. Jangan gunakan 0.0.0.0/0."
  type        = string
  default     = "ISI_IP_KAMU/32"
}

variable "key_name" {
  description = "Nama EC2 Key Pair yang sudah dibuat di AWS."
  type        = string
  default     = "cloudpress-key"
}

variable "instance_type" {
  description = "Tipe instance EC2."
  type        = string
  default     = "t3.micro"
}
