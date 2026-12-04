# Own Code!!
import cmath


def solve_quadratic(a:int, b:int, c:int):
    if a == 0:
        return "Not a quadratic equation ('a' cannot be 0)."

    # Calculate the discriminant
    d = (b**2) - (4 * a * c)

    # Find the two solutions
    root1 = (-b + cmath.sqrt(d)) / (2 * a)
    root2 = (-b - cmath.sqrt(d)) / (2 * a)

    # Convert to real numbers if imaginary part is 0
    if d >= 0:
        root1 = root1.real
        root2 = root2.real

    return root1, root2


# Get input from the user
print("Enter the coefficients of the quadratic equation (ax² + bx + c = 0)")

a = int(input("Enter value of a: "))
b = int(input("Enter value of b: "))
c = int(input("Enter value of c: "))

# Solve the equation
solutions = solve_quadratic(a, b, c)

# Display the result
print(f"\nRoots of {a}x² + {b}x + {c} = 0 are: {solutions}")
