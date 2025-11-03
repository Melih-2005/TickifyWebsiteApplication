@echo off
setlocal

if not exist ".env" (
    echo No .env found, copying from .env.example
    copy /Y ".env-example" ".env"
) else (
    echo .env already exists, skipping copy
)
