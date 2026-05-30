terraform {
  required_version = ">= 1.5.0"

  required_providers {
    aws = {
      source  = "hashicorp/aws"
      version = "~> 5.0"
    }
  }

  # Aktifkan remote backend setelah S3 backend siap.
  # backend "s3" {
  #   bucket         = "cloudpress-terraform-state-isi-unik"
  #   key            = "week2/terraform.tfstate"
  #   region         = "ap-southeast-1"
  #   dynamodb_table = "cloudpress-terraform-locks"
  #   encrypt        = true
  # }
}
