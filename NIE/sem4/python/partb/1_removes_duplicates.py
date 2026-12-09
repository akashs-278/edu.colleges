# Own Code!!
my_list = [10, 20, 30, 20, 40, 10, 50, 30]

new_list = []

for i in my_list:
    if i not in new_list:
        new_list.append(i) # type: ignore

print("Original list:", my_list)
print("List after removing duplicates:", new_list) # type: ignore