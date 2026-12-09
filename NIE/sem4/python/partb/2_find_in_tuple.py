# Own Code!!
my_tuple = (10, 20, 30, 20, 40, 10, 50, 30)

repeated = []

for i in my_tuple:
    if my_tuple.count(i) > 1 and i not in repeated:
        repeated.append(i) # type: ignore

print("Original tuple:", my_tuple)
print("Repeated items:", repeated) # type: ignore