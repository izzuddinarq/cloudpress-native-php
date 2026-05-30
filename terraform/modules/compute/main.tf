data "aws_ami" "amazon_linux" {
  most_recent = true
  owners      = ["amazon"]

  filter {
    name   = "name"
    values = ["al2023-ami-*-x86_64"]
  }
}

locals {
  tags = {
    Project     = var.project_name
    Environment = var.environment
    ManagedBy   = "Terraform"
  }

  user_data = <<-EOF
    #!/bin/bash
    dnf update -y
    dnf install -y httpd php php-mysqli git
    systemctl enable httpd
    systemctl start httpd
    echo "<?php echo 'CloudPress EC2 OK - '.gethostname(); ?>" > /var/www/html/index.php
    echo "<?php header('Content-Type: application/json'); echo json_encode(['status'=>'ok','service'=>'cloudpress']); ?>" > /var/www/html/health.php
  EOF
}

resource "aws_instance" "app" {
  count = 2

  ami                         = data.aws_ami.amazon_linux.id
  instance_type               = var.instance_type
  subnet_id                   = var.private_app_subnet_ids[count.index]
  vpc_security_group_ids      = [var.app_security_group_id]
  iam_instance_profile        = var.ec2_instance_profile_name
  key_name                    = var.key_name
  associate_public_ip_address = false
  user_data                   = local.user_data

  tags = merge(local.tags, {
    Name = "${var.project_name}-${var.environment}-app-${count.index + 1}"
    Role = "app-server"
  })
}
