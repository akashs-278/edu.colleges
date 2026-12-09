# Own Code!! 
my_dict = {
    1: "Apple",
    2: "Banana",
    3: "Mango",
    4: "Orange"
}

key = int(input("Enter the key to search: "))

if key in my_dict:
    print("Key already exists in the dictionary.")
else:
    print("Key does not exist in the dictionary.")