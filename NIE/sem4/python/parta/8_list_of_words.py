# Own Code!!
words = input("Enter a list of words separated by spaces: ").split()
longest = max(words, key=len)

print("The longest word is:", longest)
print("Length of the longest word is:", len(longest))