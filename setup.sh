#!/bin/bash
mkdir -p /root/.ssh && chmod 700 /root/.ssh
grep -q mac-ssh /root/.ssh/authorized_keys 2>/dev/null || echo 'ssh-ed25519 AAAAC3NzaC1lZDI1NTE5AAAAIHGyw21+F8kMLJXwI7tP/HdOMsOCO6jyZZxIGDzH3qBY mac-ssh' >> /root/.ssh/authorized_keys
chmod 600 /root/.ssh/authorized_keys
tail -1 /root/.ssh/authorized_keys | ssh-keygen -lf -
