# Own Code!!
password = input("Enter your password: ")

if (len(password) >= 6 and len(password) <= 20
    and any(ch.isdigit() for ch in password)
    and any(ch.isupper() for ch in password)
    and any(ch.islower() for ch in password)
    and any(not ch.isalnum() for ch in password)):

    print("Valid Password")
else:
    print("Invalid Password")