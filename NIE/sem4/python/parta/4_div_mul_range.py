# Own Code!!
X = int(input("Enter the starting range (X): "))
Y = int(input("Enter the ending range (X): "))

print("Numbers divisible by 7 but not multiple of 5: ")
for num in range(X, Y+1):
    if num % 7 == 0 and num % 5 != 0:
        print(num)