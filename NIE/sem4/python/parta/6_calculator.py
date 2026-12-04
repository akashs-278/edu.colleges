# Own Code!!
def add():
    num1 = int(input("Enter the first number: "))
    num2 = int(input("Enter the second number: "))
    print(f"The sum of {num1} and {num2} is {num1+num2}")

def sub():
    num1 = int(input("Enter the first number: "))
    num2 = int(input("Enter the second number: "))
    print(f"The subtraction of {num1} and {num2} is {num1-num2}")

def mul():
    num1 = int(input("Enter the first number: "))
    num2 = int(input("Enter the second number: "))
    print(f"The multiplication of {num1} and {num2} is {num1*num2}")

def div():
    num1 = int(input("Enter the first number: "))
    num2 = int(input("Enter the second number: "))
    if num2 != 0:
        print(f"The division of {num1} and {num2} is {num1/num2}")
    else:
        print("Error! Division by Zero.")

def mod():
    num1 = int(input("Enter the first number: "))
    num2 = int(input("Enter the second number: "))
    if num2 != 0:
        print(f"The modulus of {num1} and {num2} is {num1%num2}")
    else:
        print("Error! Division by Zero.")

def print_instruction():
    print("\nSelect an option:")
    print("1. Addition")
    print("2. Subtraction")
    print("3. Multiplication")
    print("4. Division")
    print("5. Modulus")
    print("6. Exit")

choice = 0

while choice != 6:
    print_instruction()
    choice = int(input("Enter your choice: "))

    if choice == 1:
        add()
    elif choice == 2:
        sub()
    elif choice == 3:
        mul()
    elif choice == 4:
        div()
    elif choice == 5:
        mod()
    elif choice == 6:
        print("Thank you for using the calculator!")
    else:
        print("Invalid choice! Please try again.")
