import sys
import xml.etree.ElementTree as ET
import xml.dom.minidom
import re


def lex_syn_error():
    """Function to print lexical or syntax error and exit"""
    print("Lexical or syntax error", file=sys.stderr)
    sys.exit(23)


#
def get_line():
    """Function to get line from stdin and strip comments

    Returns:
        string: line without comments
    """
    for line in sys.stdin:
        stripped_line = line.split("#")[0].strip()
        if stripped_line and stripped_line[0] != "#":
            return stripped_line


def check_header():
    """Function to check if header is correct"""
    line = get_line()
    if line != ".IPPcode24":
        print("Header error", file=sys.stderr)
        sys.exit(21)


def check_var(arg):
    """Function that checks 1 argument - variable

    Args:
        string arg: argument to check

    Returns:
        list: ["var"] if argument is variable
    """

    # If argument is list, join it to string
    if isinstance(arg, list):
        if len(arg) != 1:
            lex_syn_error()
        arg = "".join(arg)

    # Regex for variable validity
    var_re = r"^(LF|TF|GF)@[a-zA-Z_$&%*!?-][a-zA-Z0-9_$&%*!?-]*$"
    if re.match(var_re, arg):
        return ["var"]
    else:
        lex_syn_error()


def check_symb(arg):
    """Function that checks 1 argument - symbol

    Args:
        arg (string): argument to check

    Returns:
        list: list with type of symbol if argument is symbol
    """

    # If argument is list, join it to string
    if isinstance(arg, list):
        if len(arg) != 1:
            lex_syn_error()
        arg = "".join(arg)

    # regex for symbol validity
    var_re = r"^(LF|TF|GF)@[a-zA-Z_$&%*!?-][a-zA-Z0-9_$&%*!?-]*$"
    bool_re = r"^bool@(true|false)$"
    string_re = r'^string@((?![\s#"\\]).|\\[0-9]{3})*$'
    nil_re = r"^nil@nil$"

    # return type of symbol
    if re.match(var_re, arg):
        return ["var"]
    if re.match(bool_re, arg):
        return ["bool"]
    if re.match(string_re, arg):
        return ["string"]
    if re.match(nil_re, arg):
        return ["nil"]

    # checking for int, in each base
    if arg.startswith("int@"):
        for base in [16, 8, 10]:
            try:
                int(arg[4:], base)
                return ["int"]
            except ValueError:
                pass
    lex_syn_error()


def check_varsymbol(arg):
    """Function that checks if first argument is variable and second is symbol

    Args:
        arg (string) : string of 2 arguments to check

    Returns:
        list : list with type of arguments if they are correct
    """
    if len(arg) != 2:
        lex_syn_error()
    if not check_var(arg[0]):
        lex_syn_error()
    symbol = check_symb(arg[1])
    if not symbol:
        lex_syn_error()
    symbol = "".join(symbol)
    return ["var", symbol]


def check_var_symb_symb(arg):
    """Function that checks if first argument is variable and second and third are symbols

    Args:
        arg (string): string of 3 arguments to check

    Returns:
        list : list with type of arguments if they are correct
    """
    if len(arg) != 3:
        lex_syn_error()
    if not check_var(arg[0]):
        lex_syn_error()
    symbol1 = check_symb(arg[1])
    symbol2 = check_symb(arg[2])
    if not symbol1 or not symbol2:
        lex_syn_error()
    symbol1 = "".join(symbol1)
    symbol2 = "".join(symbol2)

    return ["var", symbol1, symbol2]


def check_zero_args(arg):
    """Function that checks if there are no arguments

    Args:
        arg (string): string of arguments to check

    Returns:
        list: empty list if there are no arguments
    """
    if len(arg) != 0:
        lex_syn_error()
    return []


def check_label(arg):
    """Function that checks if argument is label

    Args:
        arg (string): argument to check

    Returns:
        list: ["label"] if argument is label
    """
    if isinstance(arg, list):
        if len(arg) != 1:
            lex_syn_error()
        arg = "".join(arg)

    label_re = r"^[a-zA-Z_$&%*!?-][a-zA-Z0-9_$&%*!?-]*$"

    if not re.match(label_re, arg):
        lex_syn_error()
    return ["label"]


def check_label_sym_sym(arg):
    """Function that checks if first argument is label and second and third are symbols

    Args:
        arg (string): string of 3 arguments to check

    Returns:
        list: list with type of arguments if they are correct
    """

    if len(arg) != 3:
        lex_syn_error()
    if not check_label(arg[0]):
        lex_syn_error()

    symbol1 = check_symb(arg[1])
    symbol2 = check_symb(arg[2])

    if not symbol1 or not symbol2:
        lex_syn_error()
    symbol1 = "".join(symbol1)
    symbol2 = "".join(symbol2)

    return ["label", symbol1, symbol2]


def check_var_type(arg):
    """Function that checks if first argument is variable and second is type

    Args:
        arg (string): string of 2 arguments to check

    Returns:
        list: list with type of arguments if they are correct
    """
    if len(arg) != 2:
        lex_syn_error()
    if not check_var(arg[0]):
        lex_syn_error()
    type_re = r"^(int|bool|string)$"
    if re.match(type_re, arg[1]):
        return ["var", "type"]
    lex_syn_error()


# Dictionary of instructions, with arguments they need as keys and functions as values
Instructions = {
    "MOVE": check_varsymbol,
    "CREATEFRAME": check_zero_args,
    "PUSHFRAME": check_zero_args,
    "POPFRAME": check_zero_args,
    "DEFVAR": check_var,
    "CALL": check_label,
    "RETURN": check_zero_args,
    "PUSHS": check_symb,
    "POPS": check_var,
    "ADD": check_var_symb_symb,
    "SUB": check_var_symb_symb,
    "MUL": check_var_symb_symb,
    "IDIV": check_var_symb_symb,
    "LT": check_var_symb_symb,
    "GT": check_var_symb_symb,
    "EQ": check_var_symb_symb,
    "AND": check_var_symb_symb,
    "OR": check_var_symb_symb,
    "NOT": check_varsymbol,
    "INT2CHAR": check_varsymbol,
    "STRI2INT": check_var_symb_symb,
    "READ": check_var_type,
    "WRITE": check_symb,
    "CONCAT": check_var_symb_symb,
    "STRLEN": check_varsymbol,
    "GETCHAR": check_var_symb_symb,
    "SETCHAR": check_var_symb_symb,
    "TYPE": check_varsymbol,
    "LABEL": check_label,
    "JUMP": check_label,
    "JUMPIFEQ": check_label_sym_sym,
    "JUMPIFNEQ": check_label_sym_sym,
    "EXIT": check_symb,
    "DPRINT": check_symb,
    "BREAK": check_zero_args,
}


def create_xml_tree():
    """Function to create XML tree from input file

    Returns:
        xml.etree.ElementTree.Element: XML tree
    """
    root = ET.Element("program")
    root.set("language", "IPPcode24")

    order = 1
    line = get_line()
    # Loop through lines and create XML elements
    while line:
        parts = line.split()
        opcode = parts[0].upper()
        args = parts[1:]
        instruction = ET.SubElement(root, "instruction")
        instruction.set("order", str(order))
        instruction.set("opcode", opcode)
        # Check if there is another header
        if opcode == ".IPPCODE24":
            print("Header already defined", file=sys.stderr)
            exit(23)
        # Check if opcode is valid
        if opcode not in Instructions:
            print("Unknown opcode", file=sys.stderr)
            exit(22)

        # Call a function to check arguments, this calls function from Instructions dict based on opcode
        arguments = Instructions[opcode](args)

        # Create XML elements for arguments
        for i in range(len(arguments)):
            arg = ET.SubElement(instruction, "arg" + str(i + 1))
            arg.set("type", arguments[i])
            if arguments[i] in ["string", "int", "bool", "nil"]:
                arg.text = remove_prefix(args[i])
            else:
                arg.text = args[i]

        line = get_line()
        order += 1
    return root


def remove_prefix(arg):
    """Function to remove prefix from argument

    Args:
        arg (string): argument to remove prefix from
    Returns:
        string: argument without prefix
    """
    arg = arg.split("@", 1)[1]
    return arg


def main():
    """Main function"""

    # Checks for help parameter
    if len(sys.argv) == 2:
        if sys.argv[1] == "--help":
            print("Usage: python3 parse.py < input_file > output_file")
            sys.exit(0)

    check_header()
    try:
        root = create_xml_tree()
        dom = xml.dom.minidom.parseString(ET.tostring(root))
        print(dom.toprettyxml(encoding="UTF-8").decode("UTF-8"))
    except Exception as e:
        lex_syn_error()


if __name__ == "__main__":
    main()
