#!/usr/bin/env python

from distutils.core import setup

import time

r = 1
v = time.strftime("%Y%m%d%H%M")

projectname = "achilles"

setup(
    name=projectname,
    version=v,
    url="https://repo.zoidtechnologies.com/%s/" % (projectname),
    author="zoid technologies",
    author_email="%s@projects.zoidtechnologies.com" % (projectname),
    py_modules=["libachilles", "achilles"],
    requires=["bbsengine6>=0.5.0.dev20261106", "psycopg"],  # was ttyio5, bbsengine5
    scripts=["achilles"],
    license="GPLv3+",
    provides=[projectname],
    classifiers=[
        "Programming Language :: Python :: 3.9",
        "Environment :: Console",
        "Development Status :: 4 - Beta",
        "Intended Audience :: End Users",
        "Operating System :: POSIX",
        "Topic :: Terminals",
        "License :: OSI Approved :: GNU General Public License v3 (GPLv3+)",
        "Topic :: Communications :: BBS",
        "Topic :: Scientific/Engineering :: Image Processing",
        "Topic :: Scientific/Engineering :: Image Recognition",
    ],
    long_description="""achilles -- tracking use of MSG (mono-sodium glutamate) and related additives.""",
    command_options={
        "build_sphinx": {
            "project": projectname,
            "version": v,
            "release": r,
            "source_dir": ("setup.py", "doc/"),
        }
    },
)
