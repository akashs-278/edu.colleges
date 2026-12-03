import math


def is_perfect_square(x:int):
  s = math.isqrt(x)
  return s * s == x


def is_fibonacci(n:int):
  if n < 0:
    return False
  return is_perfect_square(5 * n * n + 4) or is_perfect_square(5 * n * n - 4)


num = int(input("Enter a number : "))
print(is_fibonacci(num))

# print(is_fibonacci(13))  # True
# print(is_fibonacci(10))  # False
